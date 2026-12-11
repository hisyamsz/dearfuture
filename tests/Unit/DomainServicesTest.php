<?php

namespace Tests\Unit;

use App\Services\EmailPrivacyService;
use App\Services\HtmlSanitizerService;
use Tests\TestCase;

class DomainServicesTest extends TestCase
{
    public function test_html_sanitizer_keeps_allowlist_and_strips_dangerous_tags_and_attributes(): void
    {
        $sanitizer = new HtmlSanitizerService;

        $dirty = '<p onclick="alert(1)">Hello <b>future</b> <i>me</i></p>'
            .'<script>evil()</script>'
            .'<blockquote style="color:red">Stay kind</blockquote>'
            .'<ul><li>Walk<br>daily</li></ul>'
            .'<a href="https://evil.example">Link text</a>';

        $clean = $sanitizer->sanitizeLetterHtml($dirty);

        $this->assertSame(
            '<p>Hello <strong>future</strong> <em>me</em></p><blockquote>Stay kind</blockquote><ul><li>Walk<br>daily</li></ul>Link text',
            $clean
        );
    }

    public function test_email_privacy_service_masks_and_hashes_deterministically(): void
    {
        $service = new EmailPrivacyService;

        $this->assertSame('a***@example.com', $service->maskEmailForAdmin('Alex@Example.com'));
        $this->assertSame(
            $service->hashEmailWithPepper('alex@example.com'),
            $service->hashEmailWithPepper('  ALEX@EXAMPLE.COM ')
        );
        $this->assertSame(64, strlen($service->hashEmailWithPepper('alex@example.com')));
    }
}
