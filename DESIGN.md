---
name: DearFuture
description: Still Sumi Ink Sheet — calm, warm-paper stationery and drifting indigo sumi ink for private letters sealed across time.
colors:
  indigo: "#081838"
  indigo-hover: "#122852"
  crimson: "#8B292B"
  crimson-hover: "#701E20"
  paper-ground: "#F4F3E7"
  paper-rail: "#F7F7ED"
  paper-surface: "#FAF9F1"
  ink-deep: "#0B192F"
  ink-primary: "#142238"
  ink-body: "#4C4B48"
  ink-muted: "#767676"
  ink-faint: "#9B9B94"
  rule-hairline: "#E4E4DC"
  rule-strong: "#C9C9BE"
  ivory-bg: "#F6F5E6"
  ivory-border: "#DDD9C8"
  ivory-ink: "#1C2634"
  midnight-bg: "#243547"
  midnight-border: "#8B8064"
  midnight-ink: "#F2F4F4"
  midnight-muted: "#9BA5B4"
  midnight-accent: "#C7B27B"
  sage-bg: "#D7DCCC"
  sage-border: "#8F9B84"
  sage-ink: "#293727"
  sage-accent: "#6D7A4D"
  postcard-bg: "#F1E5D1"
  postcard-border: "#C5B69C"
  postcard-ink: "#27271D"
  postcard-accent: "#7D7262"
  admin-canvas: "#F5F5F0"
  admin-card: "#FFFFFF"
  admin-delivered: "#294D32"
  admin-chart-secondary: "#8092AB"
typography:
  display:
    fontFamily: "Pochaevsk, Georgia, 'Times New Roman', serif"
    fontSize: "2.875rem"
    fontWeight: 400
    lineHeight: 1.15
    letterSpacing: "-0.015em"
  headline:
    fontFamily: "Pochaevsk, Georgia, 'Times New Roman', serif"
    fontSize: "2.25rem"
    fontWeight: 400
    lineHeight: 1.18
    letterSpacing: "0em"
  title:
    fontFamily: "Pochaevsk, Georgia, 'Times New Roman', serif"
    fontSize: "1.5rem"
    fontWeight: 400
    lineHeight: 1.3
    letterSpacing: "0em"
  letter-prose:
    fontFamily: "Pochaevsk, Georgia, 'Times New Roman', serif"
    fontSize: "1.125rem"
    fontWeight: 400
    lineHeight: 1.84
    letterSpacing: "0em"
  body:
    fontFamily: "Actor, ui-sans-serif, system-ui, -apple-system, sans-serif"
    fontSize: "0.96875rem"
    fontWeight: 400
    lineHeight: 1.6
    letterSpacing: "0em"
  label:
    fontFamily: "Actor, ui-sans-serif, system-ui, -apple-system, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 400
    lineHeight: 1.4
    letterSpacing: "0.12em"
  hand-accent:
    fontFamily: "Caveat, Georgia, cursive"
    fontSize: "1.25rem"
    fontWeight: 500
    lineHeight: 1.2
    letterSpacing: "-0.01em"
  mono:
    fontFamily: "'IBM Plex Mono', ui-monospace, SFMono-Regular, monospace"
    fontSize: "0.75rem"
    fontWeight: 400
    lineHeight: 1.4
    letterSpacing: "0.12em"
rounded:
  xs: "4px"
  sm: "6px"
  button: "7px"
  md: "8px"
  lg: "12px"
  full: "999px"
spacing:
  xs: "8px"
  sm: "16px"
  md: "24px"
  lg: "32px"
  xl: "48px"
  2xl: "56px"
components:
  button-primary:
    backgroundColor: "{colors.indigo}"
    textColor: "#F6F6F5"
    typography: "{typography.body}"
    rounded: "{rounded.button}"
    padding: "14px 28px"
  button-primary-hover:
    backgroundColor: "{colors.indigo-hover}"
  button-secondary:
    backgroundColor: "{colors.paper-surface}"
    textColor: "{colors.ink-primary}"
    typography: "{typography.body}"
    rounded: "{rounded.button}"
    padding: "12px 20px"
  button-secondary-hover:
    backgroundColor: "#EFECE0"
  button-danger:
    backgroundColor: "{colors.paper-surface}"
    textColor: "{colors.crimson}"
    typography: "{typography.body}"
    rounded: "{rounded.sm}"
    padding: "8px 16px"
  button-danger-hover:
    backgroundColor: "#FDF5F4"
  input-field:
    backgroundColor: "{colors.paper-surface}"
    textColor: "{colors.ink-deep}"
    typography: "{typography.body}"
    rounded: "{rounded.sm}"
    padding: "10px 14px"
  chip-filter:
    backgroundColor: "{colors.paper-surface}"
    textColor: "{colors.ink-body}"
    typography: "{typography.body}"
    rounded: "{rounded.sm}"
    padding: "8px 14px"
  chip-filter-active:
    backgroundColor: "{colors.indigo}"
    textColor: "#F6F6F5"
  chip-mood:
    backgroundColor: "{colors.paper-ground}"
    textColor: "{colors.ink-body}"
    typography: "{typography.body}"
    rounded: "{rounded.full}"
    padding: "6px 14px"
  rail-nav:
    backgroundColor: "{colors.paper-rail}"
    textColor: "{colors.ink-deep}"
    typography: "{typography.body}"
    width: "148px"
    padding: "28px 16px"
  card-stationery:
    backgroundColor: "{colors.ivory-bg}"
    textColor: "{colors.ivory-ink}"
    rounded: "{rounded.md}"
    padding: "16px"
  letter-sheet:
    backgroundColor: "{colors.ivory-bg}"
    textColor: "{colors.ivory-ink}"
    rounded: "{rounded.lg}"
    padding: "48px"
  wax-seal-envelope:
    backgroundColor: "{colors.ivory-bg}"
    textColor: "{colors.ink-deep}"
    rounded: "{rounded.lg}"
    width: "256px"
    height: "176px"
---

# Design System: DearFuture

## Overview

**Creative North Star: "The Still Sumi Ink Sheet"**

DearFuture occupies a quiet basin of warm paper and drifting indigo sumi ink (`medium-native-fluid-ink-basin`, `seed:ab34e632b0c68a8f`). Every public page feels like unhurried personal correspondence resting on real stationery: tactile ivory paper grain (`#F4F3E7`), a slender archival left rail holding navigation and the ink-wave crest, deep sumi-indigo typography (`#0B192F`), and feathered suminagashi ink washes drifting strictly along the upper-right margin so the writing and reading canvas stays calm and unobstructed.

The system enforces a strict separation of two worlds. Public surfaces (`/`, `/write`, `/open/{code}`, `/manage/{code}`, `/verify/{code}`, `/preferences/{code}`, `/report/{code}`, `/how-it-works`, `/privacy`) belong entirely to stationery, plain everyday English, and deliberate ritual — culminating in an interactive wax-seal opening animation on arrival day and clean Print/PDF output. The private Operations Console (`/admin/*`) shares the deep indigo anchor (`#0B192F`) and serif display voice for headings, but strips away every paper texture, ink plate, and wax seal in favor of a flat, content-blind operational workspace.

Confirmed visual rejections include cluttered SaaS marketing grids, dark-mode tech vaults, metric badges or dashboard cards on public pages, decorative kickers above headings, and any cryptographic or server jargon in public UI copy.

**Key Characteristics:**
- Warm paper-tinted public grounds (`#F4F3E7`) layered with a seamless 360px tiled paper grain plate and feathered upper-right suminagashi ink marbling.
- Slender sticky archival left rail separating persistent brand/navigation chrome from the continuous reading and writing basin.
- Literary serif display and letter prose (`Pochaevsk`) paired with calm humanist sans UI controls (`Actor`), self-hosted with zero external font CDNs.
- Four authentic letter paper themes (`Classic Ivory`, `Midnight Ink`, `Botanical Sage`, `Vintage Postcard`) that render consistently across home previews, the live `/write` preview, and `/open/{code}` reading sheets.
- Fluid, decelerating motion (`cubic-bezier(0.16, 1, 0.3, 1)`) reserved for suminagashi drift, stationery lift, and the 680ms wax-seal break — with full `prefers-reduced-motion` collapse.
- Strict visual and architectural boundary between warm public stationery and the flat, content-blind Admin Operations Console.

## Colors

Warm ivory paper grounds carry deep sumi-indigo ink for authority and clarity, punctuated sparingly by hand-pressed sealing-wax crimson and four distinct stationery stocks.

### Primary
- **Sumi Indigo** (`#081838`, `--df-indigo`): Primary call-to-action buttons, active theme tabs, active recipient toggles, active mood pills, and global keyboard focus outlines (`:focus-visible`).
- **Sumi Indigo Hover** (`#122852`, `--df-indigo-hover`): Hover state for primary indigo buttons and active controls.

### Secondary
- **Sealing-Wax Crimson** (`#8B292B`, `--df-crimson`): Hand-pressed crimson wax seal accent, live text input caret (`caret-color`), required-field indicator when sending to someone else, destructive button labels, form validation alerts, and failed-delivery counts in Admin.
- **Sealing-Wax Crimson Hover** (`#701E20`, `--df-crimson-hover`): Pressed and hover state for crimson destructive confirmations.

### Neutral
- **Paper Ground** (`#F4F3E7`, `--df-ground`): Global public page canvas, overlaid with `/assets/plates/paper-ground.png` tiled at `360px` width. Note: landed subtly warmer-olive than the initial `#F3F0EA` direction note so the paper grain plate blends seamlessly.
- **Archival Rail Paper** (`#F7F7ED`, `--df-rail`): Sticky left navigation rail (`rgba(247, 247, 237, 0.94)` on flagship Home; `95%` opacity on inner public pages) and mobile top bar.
- **Clean Sheet Surface** (`#FAF9F1`, `--df-surface`): Form inputs, collapsible option panels, envelope reveal containers, secondary buttons, and unselected filter tabs.
- **Deep Sumi Ink** (`#0B192F`, `--df-ink-deep`): Display headlines, section headings, active navigation labels, input values, and the Admin Operations Console sidebar ground.
- **Primary Ink** (`#142238`, `--df-ink-primary`): Secondary button text, form labels, letter editor prose, and dark interactive text.
- **Body Ink** (`#4C4B48`, `--df-ink-body`): Everyday paragraphs, hero subcopy, descriptions, and secondary helper statements.
- **Muted Slate Ink** (`#767676`, `--df-ink-muted`): Rail footer note (`No account needed`), optional field annotations, and quiet helper captions.
- **Faint Archive Ink** (`#9B9B94`, `--df-ink-faint`): Scrollbar thumb hover and subtle decorative delimiters.
- **Hairline Rule** (`#E4E4DC`, `--df-rule`): Primary `1px` borders separating the left rail, mobile header, and section dividers (with `#DFDFD7` used on editorial section rules).
- **Strong Rule** (`#C9C9BE`, `--df-rule-strong`): Form input borders, unselected control strokes, scrollbar thumb, and button outlines (with `#4F5765` on high-contrast secondary CTA buttons).

### Letter Paper Themes (Four Required Stationery Stocks)
Every letter preview, live writer preview, and opened letter sheet supports all four stocks with full contrast:
- **Classic Ivory** *(default)*: Cream stock (`#F6F5E6`), parchment hairline border (`#DDD9C8`), dark slate ink (`#1C2634`), crimson wax seal accent (`#8B292B`, `/assets/plates/wax-seal-crimson.png`).
- **Midnight Ink**: Deep indigo-slate stock (`#243547`), muted antique gold frame (`#8B8064` token; `#C7B27B` hairline inner rules and uppercase metadata; `#3E5369` outer sheet edge), pale ivory prose (`#F2F4F4`), soft slate secondary copy (`#9BA5B4`), crimson wax seal on opened sheets, and CSS concave corner brackets on preview cards.
- **Botanical Sage**: Pale sage stock (`#D7DCCC`), sage-olive frame (`#8F9B84`), deep forest ink (`#293727`, deepened to `#1F2D1D` on rendered cards for higher contrast), olive wax accent (`#6D7A4D`, `/assets/plates/wax-seal-olive.png`), layered over the pressed olive border plate (`/assets/plates/sage-botanical-frame.png`).
- **Vintage Postcard**: Warm parchment stock (`#F1E5D1`), tan border (`#C5B69C`), sepia-charcoal ink (`#27271D`), weathered taupe accent (`#7D7262`), double hairline inner border, monospace metadata, and the dated postmark plate (`/assets/plates/postcard-stamp.png`).

### Admin Operational Palette
- **Operational Canvas** (`#F5F5F0`): Flat neutral background with `background-image: none` (zero paper grain).
- **Admin Rail** (`#0B192F`): Deep Sumi Ink sidebar with `#E6E9EE` / `#A6B3C6` links and `#C7B27B` accent markers.
- **Admin Card** (`#FFFFFF`): Clean white operational panels with `1px solid #E2E2DA` borders.
- **Operational Status Tones**: Delivered green (`#294D32`), failed crimson (`#8B292B`), and secondary delivered-volume bar slate (`#8092AB`).

### Named Rules
**The Still Margin Ink Rule.** Suminagashi indigo marbling belongs exclusively to the quiet upper-right (and subtle lower-right) margins via feathered gradient masks; it never sits behind form controls or obscures letter prose.

**The Wax Seal Rarity Rule.** Sealing-wax crimson (`#8B292B`) is reserved for the physical wax seals, text caret, required markers, validation errors, and permanent-delete warnings — never for primary navigation or generic promotional buttons.

**The Four-Stock Fidelity Rule.** Classic Ivory, Midnight Ink, Botanical Sage, and Vintage Postcard must preserve their exact ground, ink, inner framing, and seal/postmark pairing identically across `/`, `/write`, and `/open/{code}`.

## Typography

**Display & Letter Prose Font:** `Pochaevsk` (with `Georgia, 'Times New Roman', serif` fallback) — self-hosted at `/fonts/pochaevsk-400-latin.woff2` (weight `400`).
**Body & UI Control Font:** `Actor` (with `ui-sans-serif, system-ui, -apple-system, sans-serif` fallback) — self-hosted at `/fonts/actor-400-latin.woff2` (weight `400`).
**Handwritten Accent Font:** `Caveat` (with `Georgia, cursive` fallback) — self-hosted at `/fonts/caveat-latin.woff2` (variable `400–700`). Used solely for the handwritten sample subtitle on the Classic Ivory stationery card.
**Postmark & Operational Mono Font:** `IBM Plex Mono` (with `ui-monospace, SFMono-Regular, monospace` fallback) — self-hosted at `/fonts/ibm-plex-mono-400-latin.woff2` (`400`) and `/fonts/ibm-plex-mono-700-latin.woff2` (`700`). Used for Vintage Postcard metadata stamps and Admin queue counters/monograms.

**Character:** Literary, unhurried, and human. Pochaevsk gives headlines and letter prose the poise of printed correspondence at single regular weight (`400`), while Actor keeps buttons, form fields, and navigation understated and effortlessly legible without competing with the letter itself. All four typefaces are self-hosted in `/public/fonts/` with `font-display: swap` and zero external font requests.

### Hierarchy
- **Display** (`400`, `3.82cqi` on desktop hero / `2.15rem` on mobile, `1.15` line-height, `-0.015em` tracking): Flagship hero thesis statement only (`Words kept still until the day they are meant to arrive.`).
- **Headline** (`400`, `2.25rem` / `text-3xl sm:text-4xl`, `2.6rem` on `/write`, `1.15–1.2` line-height): Inner page `<h1>` titles and major editorial section `<h2>` headings.
- **Title** (`400`, `1.25rem–1.5rem` / `20px–24px`, `1.3` line-height): Letter headings inside sheets, fieldset legends, collapsible section titles, and stationery preview card names (`2.16cqi`).
- **Letter Prose** (`400`, `1.125rem–1.1875rem` / `18px–19px`, `1.82–1.86` line-height, max measure `62ch–64ch`): Personal letter body paragraphs and blockquotes inside the `/write` editor, live preview, and `/open/{code}` reading sheet.
- **Body** (`400`, `0.96875rem–1rem` / `15.5px–16px`, `1.5–1.65` line-height): Explanatory copy, hero subcopy (`1.37cqi` desktop), form inputs (`15px`), and primary/secondary button labels (`15px–15.5px`).
- **Label** (`400`, `0.75rem` / `12px`, `1.4` line-height, `0.12em–0.22em` tracking, uppercase): Archival metadata (`Written Oct 14, 2026 · Opens Oct 14, 2029`), `DEARFUTURE` rail wordmark (`0.22em` tracking), and `Today's snapshot` labels. Form labels remain sentence-case at `0.875rem` (`14px`).

### Named Rules
**The Serif-for-Words, Sans-for-Controls Rule.** Pochaevsk carries headlines, letter titles, and personal letter prose; Actor carries every navigation link, button, form label, and helper line. Never set UI controls in serif or letter body copy in sans.

**The Direct Heading Rule.** Page titles and letter headings lead directly with zero decorative kickers or eyebrows stacked above them; archival dates and metadata sit quietly beneath the heading.

**The Tabular Figures Rule.** Apply `font-variant-numeric: tabular-nums` to every character counter, delivery date input, arrival countdown, step numeral, and Admin operational count so digits stay steady as values update.

## Layout

DearFuture uses a calm two-column archival rail-and-basin structure on desktop that collapses gracefully to a single-column reading flow below `960px`.

- **Flagship Home Desktop (`> 960px`, `.df-home-desktop-shell`):** Two-column grid split `10.49%` sticky archival left rail (`.df-home-rail-track`) and `89.51%` continuous right basin. The opening viewport (`.df-hero-stage`) locks to a `1203 / 756` aspect ratio with container-query sizing (`container-type: inline-size`) so the headline, dual actions, feathered upper-right suminagashi wash, four stationery cards, bottom hairline rule, and centered 3-step strip (`Write · Confirm & Seal · Open on Arrival`) remain proportioned across wide viewports. Below-the-fold sections center within `max-w-5xl` (`1024px`) with generous vertical rhythm (`py-20 lg:py-28`).
- **Inner Public Routes (`> 960px`, `.df-app-shell`):** Two-column grid with a fixed `148px` sticky left rail (`h-screen`) and `1fr` reading/writing basin (`px-5 sm:px-10 lg:px-14 py-10 sm:py-14`). Letter reading pages (`/open/{code}`) narrow to `max-w-3xl` (`768px`) for intimate margins; the `/write` workspace spans `max-w-6xl` (`1152px`) using a 12-column split (`7` columns single-column writing form + `5` columns sticky live paper preview at `xl: 1280px`).
- **Mobile & Tablet (`<= 960px`):** The desktop rail hides completely; a sticky top header (`bg-[#F7F7ED]/95`, `1px` bottom hairline) displays the circular emblem, `DEARFUTURE` wordmark, and a `Menu` button toggling a collapsible link drawer. On Home, `.df-mobile-hero` stacks the thesis, dual CTAs, a 2×2 stationery preview grid, and the 3-step strip.
- **Admin Operations Console (`layouts/admin.blade.php`):** Breaks intentionally from public proportions with a `240px` deep-navy left sidebar (`lg: 1024px+`) and a `max-w-6xl` operational canvas (`px-6 sm:px-10 py-8`).
- **Spacing Rhythm:** Built on an `8px` baseline (`8px` chip/button clusters, `16px` form grids, `24px` card gutters, `32px` fieldset dividers, `48px–56px` letter sheet padding).
- **Print / Save as PDF (`@media print`):** Elements tagged `.no-print` (left rail, mobile header, suminagashi ink wash, theme switcher, print button, safety/delete bar, footers) hide completely. `body` resets to pure `#FFFFFF` with no background grain, and `.df-letter-sheet` drops its shadow, expands to `100%` width, and renders with a clean `1px solid #D4D0C5` frame.

## Elevation & Depth

Surfaces are **flat by default** — chrome, navigation rails, form fields, collapsible options, and Admin cards separate through subtle paper-tone shifts (`#F4F3E7` → `#F7F7ED` → `#FAF9F1`) and `1px` hairline rules (`#E4E4DC`, `#C9C9BE`). Soft, indigo-tinted ambient shadows are reserved exclusively for physical stationery objects (preview cards, sealed envelopes, and opened letter sheets) so letters feel tangibly laid atop the paper basin.

### Shadow Vocabulary
- **Stationery Card Rest** (`box-shadow: 0 6px 18px rgba(15, 24, 38, 0.08), 0 1px 3px rgba(15, 24, 38, 0.05)`): Resting elevation for the four `.df-paper-card` previews on the Home hero.
- **Stationery Card Hover** (`box-shadow: 0 14px 28px rgba(15, 24, 38, 0.13), 0 3px 6px rgba(15, 24, 38, 0.07)`): Paired with `translateY(-4px)` over `360ms cubic-bezier(0.16, 1, 0.3, 1)` on hover.
- **Envelope & Countdown Rest** (`box-shadow: 0 12px 34px rgba(14, 25, 44, 0.07)`): Soft ambient shadow beneath sealed envelope cards and countdown surfaces on `/open/{code}`.
- **Letter Sheet Rest** (`box-shadow: 0 14px 38px rgba(14, 25, 44, 0.09)` to `0 18px 46px rgba(14, 25, 44, 0.10)`): Deepest public elevation, reserved for full letter reading sheets (`.df-letter-sheet`) and the live `/write` paper preview.
- **Vintage Parchment Vignette** (`box-shadow: inset 0 0 18px rgba(176, 154, 118, 0.22)`): Subtle inset edge-aging applied exclusively to Vintage Postcard previews.

### Named Rules
**The Physical-Paper-Only Shadow Rule.** Never put drop shadows on form inputs, navigation chrome, collapsible option containers, or Admin panels. Only physical paper artifacts (stationery cards, envelopes, and letter sheets) cast indigo-tinted shadows.

**The Still Water Motion Rule.** All spatial motion uses a single fluid deceleration curve (`cubic-bezier(0.16, 1, 0.3, 1)`): gentle pointer drift on the hero suminagashi plate (`900ms`, max `±5px` X / `±3px` Y, `scale(1.015)`), tactile card lift (`360ms`), and the wax-seal break (`680ms`). Every animation and pointer parallax collapses cleanly under `prefers-reduced-motion: reduce`.

## Shapes

Corners stay restrained and bookish — crisp enough to feel cut from stationery stock, softened just enough to welcome touch.

- **Tight Framing (`4px` radius):** Global `:focus-visible` outline (`2px solid #081838`, `3px` offset) and inner decorative hairlines inside Classic Ivory cards.
- **Form & Control Radius (`6px` radius):** Text inputs, selects, formatting toolbars, paper-theme tabs, date presets, mobile menu toggle, and quiet destructive buttons.
- **Primary Action Radius (`7px` radius):** Primary indigo buttons (`Write a letter`, `Send confirmation link`, `Break the wax seal`) and secondary outlined CTAs (`Read a sample letter`, `Print or Save as PDF`).
- **Card & Container Radius (`8px` radius):** Stationery preview cards (`.df-paper-card`), recipient segmented toggle container, collapsible optional sections, countdown pill, validation callouts, and Admin cards.
- **Sheet & Envelope Radius (`12px` radius):** Full opened letter sheets (`.df-letter-sheet`), live paper preview, and the interactive wax-seal envelope card.
- **Full Pill (`999px` radius):** Active left-rail navigation icon badge (`22px` circle), optional mood chips on `/write`, custom scrollbar thumb, and CSS concave corner cut-outs on the Midnight Ink card.
- **Signature Geometry:** Midnight Ink preview cards feature four pure-CSS inverted-arc corner brackets (`.df-midnight-corner`, `12px × 12px`) inset inside a double antique-gold hairline frame; Vintage Postcard preview cards feature a double border and split vertical divider that cleanly clears both the title and bottom label.

## Components

Controls feel quiet, tactile, and immediately legible — never glossy, loud, or overloaded with badges.

### Buttons
- **Shape:** Gently softened rectangular corners (`7px` radius for primary/secondary CTAs; `6px` for compact utility or destructive actions).
- **Primary:** Solid Sumi Indigo (`#081838`) fill with warm off-white Actor text (`#F6F6F5`), `14px 28px` padding (`px-7 py-3.5`), zero border, zero drop shadow.
- **Hover / Focus:** Transitions smoothly to `#122852` (`transition-colors`); keyboard focus draws a `2px solid #081838` ring offset `3px`. Disabled states drop to `60%` opacity (`Sealing your letter...`).
- **Secondary (Outlined):** Clean Sheet Surface (`#FAF9F1`, or `rgba(248, 248, 240, 0.84)` over the hero stage), `1px–1.25px solid #4F5765` stroke, Primary Ink (`#142238`) text, hovering to `#EFECE0`.
- **Quiet Destructive:** Transparent or `#FAF9F1` ground, `1px solid #C6999A` border, Sealing-Wax Crimson (`#8B292B`) text, hovering to `#FDF5F4`; expands into an inline two-step confirmation (`Yes, delete forever` in solid `#8B292B` beside `Keep it`).

### Chips & Segmented Controls
- **Paper Theme Tabs:** Rectangular chips (`6px` radius, `px-3.5 py-2`, `14px` text) in `#FAF9F1` with `1px solid #D0CFC4` border; selected state switches to solid `#081838` fill with `#F6F6F5` text.
- **Date Presets & Surprise Date Toggle:** Same `6px` chip language (`#FAF9F1` + `#C9C9BE` border, hovering border to `#081838`; active Surprise Date turns solid `#081838`).
- **Mood Chips:** Full pills (`999px` radius, `px-3.5 py-1.5`) on `/write` (`Hopeful`, `Grateful`, `Restless`, `Reflective`, `Joyful`, `Determined`), toggling between `#F4F3E7` / `#C9C9BE` and solid `#081838`.
- **Recipient Segmented Toggle:** Grouped `#FAF9F1` container (`8px` radius, `4px` inner padding, `1px solid #C9C9BE` border) holding `Myself` and `Someone else` (`6px` active indigo pill).

### Cards / Containers
- **Stationery Preview Cards (`.df-paper-card`):** `8px` radius, resting and hover indigo-tinted shadows, `translateY(-4px)` hover lift (`360ms`), each rendering its authentic stock background, decorative border/plate, Pochaevsk title, and wax seal or postmark.
- **Collapsible Optional Panels (`/write`):** Flat `#FAF9F1` (`80%` opacity) containers with `8px` radius, `1px solid #D8D7CD` border, Pochaevsk `18px` heading + muted optional descriptor on the left and plain text action (`Add` / `Change` / `Set up` / `Hide`) on the right.
- **Letter Reading Sheet (`.df-letter-sheet`):** `12px` radius, `32px` mobile / `48px–56px` desktop padding, generous `62ch–64ch` serif prose measure, header rule separating title/date metadata from the wax seal or postmark, italic left-bordered `<blockquote>`, and bottom `Today's snapshot` strip (mood + reflection answer).
- **Admin Operational Cards:** Flat `#FFFFFF` panels with `8px` radius, `1px solid #E2E2DA` border, `20px–24px` padding, zero shadows.

### Inputs / Fields
- **Style:** Clean Sheet Surface (`#FAF9F1`, or `#F4F3E7` when nested inside collapsible `#FAF9F1` panels), `1px solid #C9C9BE` border, `6px` radius, `10px 14px` padding (`px-3.5 py-2.5`), `15px` Deep Sumi Ink (`#0B192F`) text, `#8E8E85` placeholder, crimson caret (`#8B292B`).
- **Rich Letter Editor:** `8px` radius, `min-height: 260px`, `20px` padding, Pochaevsk `18px` (`1.8` line-height), paired with a minimal four-action plain-text toolbar (`B`, `I`, `Quote`, `List`) and live `tabular-nums` character count (`0 / 20,000 characters`).
- **Focus:** Global `2px solid #081838` `:focus-visible` outline (`3px` offset) or border shift to `#081838` on the letter editor.
- **Error / Warning:** Validation summary banner in `#FDF5F4` with `#D8A8A8` border and `#6E1F21` text (`role="alert"`); secret-phrase no-recovery acknowledgment in warm amber parchment (`#FBF4E9`, `#DFC9A6` border, `#543F24` text).

### Navigation
- **Archival Left Rail (Desktop `> 960px`):** Sticky full-height column (`10.49%` on Home, `148px` on inner routes) on `#F7F7ED` with `1px solid #E4E4DC` right border. Top displays the circular ink-wave crest (`/assets/plates/brand-emblem.png`) over uppercase `DEARFUTURE` (`0.22em` tracking); middle lists four single-stroke SVG icon + label links (`Home`, `Write a letter`, `How it works`, `Privacy`) with the active link's icon set inside a solid `#0A1C35` circle with `#F7F7EC` stroke; bottom anchors a hairline rule and envelope icon reading `No account needed`.
- **Mobile Header (`<= 960px`):** Sticky `#F7F7ED` bar with compact emblem + wordmark left and bordered `Menu` toggle right expanding a vertical link list.
- **Admin Navigation:** Dark `#0B192F` `240px` rail with `DF` monospace monogram, `Operations Console` subtitle, four operational routes (`bg-white/12` active state), and a fixed footer statement declaring the content-blind boundary.

### Interactive Wax-Seal Opening Control
A tactile folded-envelope button (`256px × 176px`, `12px` radius, `#F6F5E6` paper stock, `#DDD9C8` border, hairline SVG envelope flap lines) centered on arrival day (`/open/{code}`) with a `80px` hand-pressed crimson (or olive for Botanical Sage) wax seal. Hovering gently scales the seal to `1.05` (`300ms`). Clicking either the envelope or the primary `Break the wax seal` button triggers `df-seal-break` (`680ms cubic-bezier(0.16, 1, 0.3, 1)`: swells to `1.08` at `-4deg`, then releases to `1.32` at `12deg` with `opacity: 0` and `blur(6px)`), revealing either the secret-phrase unlock form or the full letter sheet.

## Do's and Don'ts

### Do:
- **Do** keep public pages on warm paper ground (`#F4F3E7`) with `/assets/plates/paper-ground.png` and keep all four letter paper themes faithfully matched across previews, writing, and reading.
- **Do** use self-hosted `Pochaevsk` for display headlines and letter prose, `Actor` for all UI controls and descriptions, and `IBM Plex Mono` for Vintage Postcard metadata and Admin counters.
- **Do** write all public copy, errors, and helper text in calm, plain everyday English (`private lock`, `sealed letter`, `secret phrase`, `confirmation link`, `scheduled delivery`).
- **Do** preserve `tabular-nums` on every date, countdown, character count, and operational figure, and maintain the `2px solid #081838` `:focus-visible` ring and `prefers-reduced-motion` fallbacks on all interactive rituals.
- **Do** tag navigation rails, decorative ink washes, and utility controls with `.no-print` so letters print and export to PDF cleanly on white paper.
- **Do** keep the Admin Operations Console strictly flat (`#F5F5F0` canvas, `#0B192F` rail, `#FFFFFF` cards, zero paper textures or ink plates) and 100% content-blind.

### Don't:
- **Don't** place metric cards, dashboard widgets, technical status badges, or SaaS feature grids on any public DearFuture screen.
- **Don't** add decorative kickers or eyebrows above page headlines or letter titles — headings lead directly, with metadata placed below.
- **Don't** use banned technical or cryptographic jargon on public pages (never write `Encryption`, `E2EE`, `AES-GCM`, `ciphertext`, `Token`, `hash`, `UUID`, `payload`, `Queue`, `cron`, `worker`, `Database`, `server`, or `API`).
- **Don't** load external font CDNs (Google Fonts, Typekit) or un-hosted raster assets; every font lives in `/public/fonts/` and every plate lives in `/public/assets/plates/`.
- **Don't** apply drop shadows to form fields, navigation chrome, collapsible option containers, or Admin cards — shadows belong only to physical paper cards, envelopes, and letter sheets.
- **Don't** fabricate user counts, letter volumes, testimonials, or unlabelled sample letters; any illustrative sample must be clearly marked as a sample.
