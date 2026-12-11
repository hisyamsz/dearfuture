const FORMAT_CONFIG = {
    png: { mime: 'image/png', ext: 'png', quality: undefined },
    jpg: { mime: 'image/jpeg', ext: 'jpg', quality: 0.92 },
    webp: { mime: 'image/webp', ext: 'webp', quality: 0.92 },
};

const MIME_TO_EXT = {
    'image/png': 'png',
    'image/jpeg': 'jpg',
    'image/webp': 'webp',
};

function loadImage(src, required = false) {
    return new Promise((resolve, reject) => {
        if (!src) {
            resolve(null);
            return;
        }
        const img = new Image();
        img.decoding = 'async';
        img.onload = () => resolve(img);
        img.onerror = () => (required ? reject(new Error('Photo could not be loaded for export.')) : resolve(null));
        img.src = src;
    });
}

function drawRoundedRectPath(ctx, x, y, width, height, radius) {
    const r = Math.min(radius, width / 2, height / 2);
    ctx.beginPath();
    ctx.moveTo(x + r, y);
    ctx.arcTo(x + width, y, x + width, y + height, r);
    ctx.arcTo(x + width, y + height, x, y + height, r);
    ctx.arcTo(x, y + height, x, y, r);
    ctx.arcTo(x, y, x + width, y, r);
    ctx.closePath();
}

function drawCoverImage(ctx, img, x, y, width, height) {
    const imgRatio = img.naturalWidth / Math.max(1, img.naturalHeight);
    const boxRatio = width / Math.max(1, height);
    let sx = 0;
    let sy = 0;
    let sw = img.naturalWidth;
    let sh = img.naturalHeight;

    if (imgRatio > boxRatio) {
        sw = img.naturalHeight * boxRatio;
        sx = (img.naturalWidth - sw) / 2;
    } else {
        sh = img.naturalWidth / boxRatio;
        sy = (img.naturalHeight - sh) / 2;
    }

    ctx.drawImage(img, sx, sy, sw, sh, x, y, width, height);
}

function drawHorizontalRule(ctx, x, y, width, color) {
    ctx.strokeStyle = color;
    ctx.lineWidth = 1;
    ctx.beginPath();
    ctx.moveTo(x, y);
    ctx.lineTo(x + width, y);
    ctx.stroke();
}

function extractInlineRuns(node, state = { bold: false, italic: false }) {
    const runs = [];
    node.childNodes.forEach((child) => {
        if (child.nodeType === Node.TEXT_NODE) {
            const text = (child.textContent || '').replace(/\s+/g, ' ');
            if (text) {
                runs.push({ text, bold: state.bold, italic: state.italic, isBreak: false });
            }
            return;
        }
        if (child.nodeType !== Node.ELEMENT_NODE) {
            return;
        }
        const tag = child.tagName.toLowerCase();
        if (tag === 'br') {
            runs.push({ text: '', bold: false, italic: false, isBreak: true });
            return;
        }
        runs.push(...extractInlineRuns(child, {
            bold: state.bold || tag === 'strong' || tag === 'b',
            italic: state.italic || tag === 'em' || tag === 'i',
        }));
    });
    return runs;
}

function parseListBlocks(listNode, isOrdered) {
    return Array.from(listNode.children)
        .filter((el) => el.tagName.toLowerCase() === 'li')
        .map((li, index) => ({
            kind: 'list',
            prefix: isOrdered ? `${index + 1}. ` : '• ',
            runs: extractInlineRuns(li),
        }))
        .filter((block) => block.runs.some((run) => !run.isBreak && run.text.trim() !== ''));
}

function parseLetterBlocks(bodyHtml) {
    const doc = new DOMParser().parseFromString(`<div>${bodyHtml || ''}</div>`, 'text/html');
    const root = doc.body.firstElementChild;
    if (!root) {
        return [];
    }

    const blocks = [];
    const pushIfNotEmpty = (runs, kind = 'paragraph') => {
        if (runs.some((run) => !run.isBreak && run.text.trim() !== '')) {
            blocks.push({ kind, prefix: '', runs });
        }
    };

    root.childNodes.forEach((node) => {
        if (node.nodeType === Node.TEXT_NODE) {
            const text = (node.textContent || '').trim();
            if (text) {
                pushIfNotEmpty([{ text, bold: false, italic: false, isBreak: false }]);
            }
            return;
        }
        if (node.nodeType !== Node.ELEMENT_NODE) {
            return;
        }
        const tag = node.tagName.toLowerCase();
        if (tag === 'blockquote') {
            pushIfNotEmpty(extractInlineRuns(node, { bold: false, italic: true }), 'blockquote');
        } else if (tag === 'ul' || tag === 'ol') {
            blocks.push(...parseListBlocks(node, tag === 'ol'));
        } else {
            pushIfNotEmpty(extractInlineRuns(node), 'paragraph');
        }
    });

    return blocks;
}

function makeProseFont(sizePx, { bold = false, italic = false } = {}) {
    return `${italic ? 'italic ' : ''}${bold ? '700 ' : '400 '}${sizePx}px 'Pochaevsk', Georgia, 'Times New Roman', serif`;
}

function wrapStyledRuns(ctx, runs, maxWidth, fontSize) {
    const lines = [];
    let currentLine = [];
    let currentWidth = 0;

    runs.forEach((run) => {
        if (run.isBreak) {
            lines.push(currentLine);
            currentLine = [];
            currentWidth = 0;
            return;
        }
        ctx.font = makeProseFont(fontSize, run);
        run.text.split(/(\s+)/).filter(Boolean).forEach((token) => {
            const isSpace = /^\s+$/.test(token);
            if (isSpace && currentLine.length === 0) {
                return;
            }
            const tokenWidth = ctx.measureText(token).width;
            if (!isSpace && currentWidth + tokenWidth > maxWidth && currentLine.length > 0) {
                lines.push(currentLine);
                currentLine = [];
                currentWidth = 0;
            }
            if (!(isSpace && currentLine.length === 0)) {
                currentLine.push({ text: token, bold: run.bold, italic: run.italic, width: tokenWidth });
                currentWidth += tokenWidth;
            }
        });
    });

    if (currentLine.length > 0 || lines.length === 0) {
        lines.push(currentLine);
    }

    return lines;
}

function wrapPlainText(ctx, text, maxWidth, font) {
    ctx.font = font;
    const words = String(text || '').trim().split(/\s+/).filter(Boolean);
    if (words.length === 0) {
        return [];
    }

    const lines = [];
    let line = words[0];
    for (let i = 1; i < words.length; i += 1) {
        const candidate = `${line} ${words[i]}`;
        if (ctx.measureText(candidate).width <= maxWidth) {
            line = candidate;
        } else {
            lines.push(line);
            line = words[i];
        }
    }
    lines.push(line);

    return lines;
}

function layoutPhotoCollage(count, contentX, contentWidth, startY) {
    if (count <= 0) {
        return { cards: [], height: 0 };
    }
    const centerX = contentX + contentWidth / 2;

    if (count === 1) {
        return {
            height: 374,
            cards: [{ index: 0, cx: centerX, cy: startY + 186, width: 360, height: 340, angleDeg: -1.4 }],
        };
    }
    if (count === 2) {
        return {
            height: 366,
            cards: [
                { index: 0, cx: centerX - 166, cy: startY + 180, width: 320, height: 312, angleDeg: -3.4 },
                { index: 1, cx: centerX + 166, cy: startY + 172, width: 320, height: 312, angleDeg: 3.1 },
            ],
        };
    }
    return {
        height: 340,
        cards: [
            { index: 0, cx: centerX - 248, cy: startY + 172, width: 264, height: 276, angleDeg: -4.6 },
            { index: 2, cx: centerX + 248, cy: startY + 172, width: 264, height: 276, angleDeg: 4.4 },
            { index: 1, cx: centerX, cy: startY + 152, width: 264, height: 276, angleDeg: 0.7 },
        ],
    };
}

function drawPolaroidCard(ctx, card, photo, loadedImg) {
    ctx.save();
    ctx.translate(card.cx, card.cy);
    ctx.rotate((card.angleDeg * Math.PI) / 180);

    const x = -card.width / 2;
    const y = -card.height / 2;
    const pad = 14;
    const imgW = card.width - pad * 2;
    const imgH = Math.round(imgW * 0.72);

    ctx.shadowColor = 'rgba(14, 25, 44, 0.22)';
    ctx.shadowBlur = 24;
    ctx.shadowOffsetY = 10;
    drawRoundedRectPath(ctx, x, y, card.width, card.height, 8);
    ctx.fillStyle = '#FFFDF8';
    ctx.fill();

    ctx.shadowColor = 'transparent';
    ctx.strokeStyle = '#DDD8C8';
    ctx.lineWidth = 1;
    ctx.stroke();

    ctx.save();
    drawRoundedRectPath(ctx, x + pad, y + pad, imgW, imgH, 3);
    ctx.clip();
    ctx.fillStyle = '#EAE7DC';
    ctx.fillRect(x + pad, y + pad, imgW, imgH);
    drawCoverImage(ctx, loadedImg, x + pad, y + pad, imgW, imgH);
    ctx.restore();

    const captionFont = "400 14px 'Pochaevsk', Georgia, serif";
    const captionLines = wrapPlainText(ctx, (photo.caption || '').trim() || `Photo ${card.index + 1}`, imgW, captionFont).slice(0, 2);
    ctx.font = captionFont;
    ctx.fillStyle = '#33363C';
    ctx.textBaseline = 'top';
    captionLines.forEach((line, idx) => ctx.fillText(line, x + pad, y + pad + imgH + 12 + idx * 20));
    ctx.restore();
}

function measureLetterLayout(ctx, letterData, theme, photos) {
    const logicalWidth = 1040;
    const outerPad = 48;
    const sheetW = logicalWidth - outerPad * 2;
    const contentW = sheetW - 144;
    const sealAreaW = theme.sealKind === 'stamp' ? 148 : 88;

    const titleLines = wrapPlainText(ctx, letterData.title || 'A letter from the past', contentW - sealAreaW - 24, "400 42px 'Pochaevsk', Georgia, serif");
    const titleBlockH = Math.max(1, titleLines.length) * 52;
    const headerContentH = Math.max(titleBlockH + (letterData.meta ? 34 : 0), theme.sealKind === 'stamp' ? 84 : 78);

    const measuredBlocks = parseLetterBlocks(letterData.bodyHtml || '').map((block) => {
        const indent = block.kind === 'blockquote' ? 28 : (block.kind === 'list' ? 26 : 0);
        return { ...block, indent, lines: wrapStyledRuns(ctx, block.runs, contentW - indent, 22) };
    });

    let proseHeight = 0;
    measuredBlocks.forEach((block, idx) => {
        proseHeight += block.lines.length * 40 + (idx < measuredBlocks.length - 1 ? (block.kind === 'list' ? 10 : 22) : 0);
    });

    const photoLayout = photos.length > 0 ? layoutPhotoCollage(photos.length, outerPad + 72, contentW, 0) : { cards: [], height: 0 };
    const photoSectionH = photos.length > 0 ? 66 + photoLayout.height : 0;

    const snapshot = measureSnapshot(ctx, letterData, contentW);
    const senderBannerH = letterData.senderIdentity ? 56 : 0;
    const sheetH = 68 + headerContentH + 32 + Math.max(proseHeight, 60) + (photos.length ? 36 + photoSectionH : 0) + (snapshot.hasSnapshot ? 38 + snapshot.height : 0) + 104;

    return {
        logicalWidth,
        logicalHeight: outerPad * 2 + senderBannerH + sheetH,
        outerPad,
        sheetW,
        sheetH,
        contentX: outerPad + 72,
        contentW,
        senderBannerH,
        titleLines,
        titleBlockH,
        headerContentH,
        measuredBlocks,
        snapshot,
    };
}

function measureSnapshot(ctx, letterData, contentW) {
    const moodText = (letterData.mood || '').trim();
    const promptText = (letterData.prompt || '').trim();
    const answerText = (letterData.answer || '').trim();
    const hasSnapshot = moodText !== '' || answerText !== '';
    if (!hasSnapshot) {
        return { hasSnapshot: false, height: 0, moodText, promptLines: [], answerLines: [] };
    }

    const colW = (contentW - 40) / 2;
    const promptLines = promptText ? wrapPlainText(ctx, promptText, colW, "400 14px 'Actor', sans-serif") : [];
    const answerLines = answerText ? wrapPlainText(ctx, `"${answerText}"`, colW, "italic 400 18px 'Pochaevsk', Georgia, serif") : [];
    const rightH = promptLines.length * 20 + (promptLines.length ? 8 : 0) + answerLines.length * 28;

    return { hasSnapshot: true, height: 46 + Math.max(moodText ? 58 : 0, rightH, 48), moodText, promptLines, answerLines };
}

function renderSenderBanner(ctx, letterData, layout) {
    if (!letterData.senderIdentity) {
        return layout.outerPad;
    }
    const y = layout.outerPad;
    const isMidnight = letterData.theme === 'midnight-ink';
    ctx.save();
    drawRoundedRectPath(ctx, layout.outerPad, y, layout.sheetW, 42, 8);
    ctx.fillStyle = isMidnight ? 'rgba(255,255,255,0.08)' : '#FAF9F1';
    ctx.fill();
    ctx.strokeStyle = isMidnight ? 'rgba(199,178,123,0.35)' : '#DDD9C8';
    ctx.lineWidth = 1;
    ctx.stroke();
    ctx.font = "400 15px 'Actor', ui-sans-serif, sans-serif";
    ctx.fillStyle = isMidnight ? '#E7ECF2' : '#4C4B48';
    ctx.textBaseline = 'middle';
    ctx.fillText(`From ${letterData.senderIdentity.name} (${letterData.senderIdentity.email})`, layout.outerPad + 20, y + 21);
    ctx.restore();

    return y + layout.senderBannerH;
}

function renderSheetChrome(ctx, theme, layout, sheetY, framePlateImg) {
    ctx.save();
    ctx.shadowColor = 'rgba(14, 25, 44, 0.14)';
    ctx.shadowBlur = 36;
    ctx.shadowOffsetY = 14;
    drawRoundedRectPath(ctx, layout.outerPad, sheetY, layout.sheetW, layout.sheetH, 14);
    ctx.fillStyle = theme.sheetBg;
    ctx.fill();
    ctx.restore();

    ctx.save();
    drawRoundedRectPath(ctx, layout.outerPad, sheetY, layout.sheetW, layout.sheetH, 14);
    ctx.clip();

    if (framePlateImg) {
        ctx.save();
        ctx.globalAlpha = 0.45;
        drawCoverImage(ctx, framePlateImg, layout.outerPad, sheetY, layout.sheetW, layout.sheetH);
        ctx.restore();
    }
    if (theme.innerBorder) {
        drawRoundedRectPath(ctx, layout.outerPad + 16, sheetY + 16, layout.sheetW - 32, layout.sheetH - 32, 8);
        ctx.strokeStyle = theme.innerBorder;
        ctx.lineWidth = 1;
        ctx.stroke();
    }
    drawRoundedRectPath(ctx, layout.outerPad + 0.5, sheetY + 0.5, layout.sheetW - 1, layout.sheetH - 1, 14);
    ctx.strokeStyle = theme.sheetBorder;
    ctx.lineWidth = 1;
    ctx.stroke();
}

function renderHeaderSection(ctx, letterData, theme, layout, startY, sealImg) {
    let y = startY;
    ctx.font = "400 42px 'Pochaevsk', Georgia, serif";
    ctx.fillStyle = theme.ink;
    ctx.textBaseline = 'top';
    layout.titleLines.forEach((line, idx) => ctx.fillText(line, layout.contentX, y + idx * 52));

    if (letterData.meta) {
        ctx.font = `400 13px ${theme.metaFont}`;
        ctx.fillStyle = theme.muted;
        ctx.fillText(letterData.meta.trim().toUpperCase(), layout.contentX, y + layout.titleBlockH + 10);
    }
    if (sealImg) {
        const w = theme.sealKind === 'stamp' ? 132 : 72;
        const h = theme.sealKind === 'stamp' ? 76 : 72;
        ctx.drawImage(sealImg, layout.contentX + layout.contentW - w, y, w, h);
    }

    y += layout.headerContentH + 14;
    drawHorizontalRule(ctx, layout.contentX, y, layout.contentW, theme.rule);

    return y + 32;
}

function renderProseSection(ctx, theme, layout, startY) {
    let y = startY;
    ctx.textBaseline = 'top';

    layout.measuredBlocks.forEach((block, blockIdx) => {
        const blockStartY = y;
        if (block.kind === 'list' && block.prefix) {
            ctx.font = makeProseFont(22);
            ctx.fillStyle = theme.ink;
            ctx.fillText(block.prefix, layout.contentX + 4, y);
        }
        block.lines.forEach((lineRuns) => {
            let lineX = layout.contentX + block.indent;
            lineRuns.forEach((run) => {
                ctx.font = makeProseFont(22, run);
                ctx.fillStyle = theme.ink;
                ctx.globalAlpha = block.kind === 'blockquote' ? 0.9 : 1;
                ctx.fillText(run.text, lineX, y);
                lineX += run.width;
            });
            ctx.globalAlpha = 1;
            y += 40;
        });
        if (block.kind === 'blockquote') {
            ctx.strokeStyle = theme.quoteRule;
            ctx.lineWidth = 2.5;
            ctx.beginPath();
            ctx.moveTo(layout.contentX + 6, blockStartY + 4);
            ctx.lineTo(layout.contentX + 6, y - 8);
            ctx.stroke();
        }
        if (blockIdx < layout.measuredBlocks.length - 1) {
            y += block.kind === 'list' ? 10 : 22;
        }
    });

    return y;
}

function renderPhotosSection(ctx, theme, layout, startY, photos, loadedPhotos) {
    if (photos.length === 0) {
        return startY;
    }
    let y = startY + 36;
    drawHorizontalRule(ctx, layout.contentX, y, layout.contentW, theme.rule);
    y += 26;

    ctx.font = "400 13px 'Actor', ui-sans-serif, sans-serif";
    ctx.fillStyle = theme.muted;
    ctx.fillText('KEEPSAKE PHOTOS', layout.contentX, y);
    y += 28;

    const positioned = layoutPhotoCollage(photos.length, layout.contentX, layout.contentW, y);
    positioned.cards.forEach((card) => drawPolaroidCard(ctx, card, photos[card.index], loadedPhotos[card.index]));

    return y + positioned.height;
}

function renderSnapshotSection(ctx, theme, layout, startY) {
    const snap = layout.snapshot;
    if (!snap.hasSnapshot) {
        return startY;
    }
    const y = startY + 38;
    drawHorizontalRule(ctx, layout.contentX, y, layout.contentW, theme.rule);
    const bodyY = y + 28;
    const colW = (layout.contentW - 40) / 2;

    if (snap.moodText) {
        ctx.font = "400 12px 'Actor', ui-sans-serif, sans-serif";
        ctx.fillStyle = theme.muted;
        ctx.fillText("TODAY'S SNAPSHOT", layout.contentX, bodyY);
        ctx.font = "400 17px 'Actor', ui-sans-serif, sans-serif";
        ctx.fillStyle = theme.snapshotText;
        ctx.fillText(`Mood when written: ${snap.moodText}`, layout.contentX, bodyY + 24);
    }
    if (snap.answerLines.length > 0) {
        const rightX = snap.moodText ? layout.contentX + colW + 40 : layout.contentX;
        let rightY = bodyY;
        if (snap.promptLines.length > 0) {
            ctx.font = "400 14px 'Actor', ui-sans-serif, sans-serif";
            ctx.fillStyle = theme.muted;
            snap.promptLines.forEach((line) => {
                ctx.fillText(line, rightX, rightY);
                rightY += 20;
            });
            rightY += 6;
        }
        ctx.font = "italic 400 18px 'Pochaevsk', Georgia, serif";
        ctx.fillStyle = theme.snapshotText;
        snap.answerLines.forEach((line) => {
            ctx.fillText(line, rightX, rightY);
            rightY += 28;
        });
    }

    return y + snap.height;
}

function canvasToBlob(canvas, formatSpec) {
    return new Promise((resolve, reject) => {
        canvas.toBlob(
            (result) => (result ? resolve(result) : reject(new Error('Could not generate image file.'))),
            formatSpec.mime,
            formatSpec.quality
        );
    });
}

function triggerBlobDownload(blob, title, fallbackExt) {
    const actualExt = MIME_TO_EXT[blob.type] || fallbackExt;
    const slug = String(title || 'dearfuture-letter')
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '')
        .slice(0, 48) || 'dearfuture-letter';

    const downloadUrl = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = downloadUrl;
    link.download = `${slug}.${actualExt}`;
    document.body.appendChild(link);
    link.click();
    link.remove();
    setTimeout(() => URL.revokeObjectURL(downloadUrl), 4000);
}

export async function exportLetterAsImage(letterData, format = 'png') {
    const formatSpec = FORMAT_CONFIG[format] || FORMAT_CONFIG.png;
    const theme = letterData.palette;
    if (!theme) {
        throw new Error('Missing paper theme palette.');
    }

    if (document.fonts && document.fonts.ready) {
        await document.fonts.ready;
    }

    const photos = Array.isArray(letterData.photos) ? letterData.photos.slice(0, 3) : [];
    const [sealImg, framePlateImg, ...loadedPhotos] = await Promise.all([
        loadImage(theme.sealSrc, false),
        loadImage(theme.framePlate, false),
        ...photos.map((item) => loadImage(item.url, true)),
    ]);

    const measureCtx = document.createElement('canvas').getContext('2d');
    if (!measureCtx) {
        throw new Error('Canvas rendering unavailable.');
    }

    const layout = measureLetterLayout(measureCtx, letterData, theme, photos);
    const canvas = document.createElement('canvas');
    canvas.width = Math.round(layout.logicalWidth * 2);
    canvas.height = Math.round(layout.logicalHeight * 2);

    const ctx = canvas.getContext('2d');
    if (!ctx) {
        throw new Error('Canvas rendering unavailable.');
    }

    ctx.scale(2, 2);
    ctx.fillStyle = theme.canvasBg;
    ctx.fillRect(0, 0, layout.logicalWidth, layout.logicalHeight);

    const sheetY = renderSenderBanner(ctx, letterData, layout);
    renderSheetChrome(ctx, theme, layout, sheetY, framePlateImg);

    let y = renderHeaderSection(ctx, letterData, theme, layout, sheetY + 68, sealImg);
    y = renderProseSection(ctx, theme, layout, y);
    y = renderPhotosSection(ctx, theme, layout, y, photos, loadedPhotos);
    y = renderSnapshotSection(ctx, theme, layout, y);

    drawHorizontalRule(ctx, layout.contentX, y + 26, layout.contentW, theme.rule);
    ctx.font = "400 12px 'Actor', ui-sans-serif, sans-serif";
    ctx.fillStyle = theme.muted;
    ctx.textBaseline = 'top';
    ctx.fillText('DEARFUTURE  ·  PRIVATE LETTERS ACROSS TIME', layout.contentX, y + 44);
    ctx.restore();

    const blob = await canvasToBlob(canvas, formatSpec);
    triggerBlobDownload(blob, letterData.title, formatSpec.ext);
}
