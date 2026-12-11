<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicRoutesAndUiConsistencyTest extends TestCase
{
    public function test_all_public_get_routes_render_successfully(): void
    {
        $routes = [
            '/',
            '/write',
            '/write?theme=midnight-ink',
            '/verify/demo-code',
            '/verify/demo-code?state=sealed',
            '/verify/demo-code?state=expired',
            '/manage/demo-code',
            '/manage/demo-code?surprise=1',
            '/open/sample-30th-birthday',
            '/open/sample-secret-phrase?theme=botanical-sage',
            '/open/sample-countdown',
            '/open/sample-surprise',
            '/preferences/demo-code',
            '/report/demo-code',
            '/how-it-works',
            '/privacy',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200, "Failed asserting 200 OK for {$uri}");
            $response->assertSee('df-app-shell');
            $response->assertSee('df-archival-rail');
            $response->assertSee('DearFuture &middot; Private letters across time', false);
            $response->assertSee('Sample letter');
            $response->assertDontSee('df-home-desktop-shell');
            $response->assertDontSee('fonts.googleapis.com');
            $response->assertDontSee('fonts.gstatic.com');
        }
    }

    public function test_pre_delivery_open_pages_return_zero_letter_prose_in_html(): void
    {
        foreach (['/open/sample-countdown', '/open/sample-surprise'] as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertDontSee('Dear future me');
            $response->assertDontSee('To me on my 30th birthday');
            $response->assertDontSee('cedar and rain');
        }
    }

    public function test_public_pages_contain_zero_banned_technical_jargon_in_visible_copy(): void
    {
        $publicRoutes = [
            '/',
            '/write',
            '/verify/demo-code',
            '/verify/demo-code?state=sealed',
            '/verify/demo-code?state=expired',
            '/manage/demo-code',
            '/open/sample-30th-birthday',
            '/open/sample-secret-phrase',
            '/open/sample-countdown',
            '/open/sample-surprise',
            '/preferences/demo-code',
            '/report/demo-code',
            '/how-it-works',
            '/privacy',
        ];

        $bannedPatterns = [
            '/\bencryption\b/i',
            '/\be2ee\b/i',
            '/\baes-gcm\b/i',
            '/\bciphertext\b/i',
            '/\btoken\b/i',
            '/\bhash\b/i',
            '/\buuid\b/i',
            '/\bpayload\b/i',
            '/\bqueue\b/i',
            '/\bcron\b/i',
            '/\bscheduler\b/i',
            '/\bworker\b/i',
            '/\bjob\b/i',
            '/\bdatabase\b/i',
            '/\brecord(?:ed|s)?\b/i',
            '/\bserver\b/i',
            '/\bapi\b/i',
            '/decryption failed/i',
            '/rate limit exceeded/i',
        ];

        foreach ($publicRoutes as $uri) {
            $html = $this->get($uri)->assertStatus(200)->getContent();
            // Strip script/style blocks and HTML tags to inspect visible reader copy only
            $withoutScripts = (string) preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', ' ', $html);
            $visibleText = html_entity_decode(strip_tags($withoutScripts), ENT_QUOTES | ENT_HTML5, 'UTF-8');

            foreach ($bannedPatterns as $pattern) {
                $this->assertDoesNotMatchRegularExpression(
                    $pattern,
                    $visibleText,
                    "Banned technical term matched {$pattern} on public route {$uri}"
                );
            }

            $this->assertDoesNotMatchRegularExpression(
                '/[—–“”‘’]/u',
                $visibleText,
                "Found em dash or curly quote in visible copy on {$uri}"
            );
        }
    }

    public function test_write_verify_and_manage_preview_flow(): void
    {
        $deliverDate = now()->addMonths(6)->format('Y-m-d');

        $storeResponse = $this->post('/write', [
            'sender_email' => 'alex@example.com',
            'recipient_mode' => 'myself',
            'letter_body' => '<p>Hello future self</p>',
            'paper_theme' => 'midnight-ink',
            'schedule_mode' => 'exact',
            'deliver_date' => $deliverDate,
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
        ]);

        $storeResponse->assertRedirect();
        $verifyUrl = (string) $storeResponse->headers->get('Location');
        $this->assertStringContainsString('/verify/letter-', $verifyUrl);

        $code = basename((string) parse_url($verifyUrl, PHP_URL_PATH));

        $this->get("/verify/{$code}")
            ->assertStatus(200)
            ->assertSee('Check your inbox to seal your letter');

        $this->post("/verify/{$code}/confirm")
            ->assertRedirect("/verify/{$code}?state=sealed");

        $this->get("/verify/{$code}?state=sealed")
            ->assertStatus(200)
            ->assertSee('Your letter is sealed and on its way.')
            ->assertSee('Midnight Ink');

        $this->post("/manage/{$code}/recipient", [
            'recipient_email' => 'updated@example.com',
        ])->assertRedirect();

        $this->get("/manage/{$code}")
            ->assertStatus(200)
            ->assertSee('updated@example.com')
            ->assertDontSee('Hello future self');

        $this->post("/manage/{$code}/sender", [
            'new_sender_email' => 'new-alex@example.com',
        ])->assertRedirect();

        $this->post("/manage/{$code}/cancel")
            ->assertRedirect("/manage/{$code}");
    }

    public function test_write_rejects_anonymous_letter_to_someone_else_and_honeypot(): void
    {
        $this->post('/write', [
            'sender_email' => 'alex@example.com',
            'recipient_mode' => 'someone_else',
            'recipient_email' => 'maya@example.com',
            'letter_body' => 'Hello Maya',
            'paper_theme' => 'classic-ivory',
            'schedule_mode' => 'exact',
            'deliver_date' => now()->addDays(10)->format('Y-m-d'),
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
        ])->assertSessionHasErrors('sender_name');

        $this->post('/write', [
            'website_url' => 'https://spam.example',
            'sender_email' => 'alex@example.com',
            'recipient_mode' => 'myself',
            'letter_body' => 'Hello',
            'paper_theme' => 'classic-ivory',
            'schedule_mode' => 'exact',
            'deliver_date' => now()->addDays(10)->format('Y-m-d'),
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
        ])->assertSessionHasErrors('letter_body');
    }

    public function test_recipient_preferences_and_report_submissions(): void
    {
        $this->post('/preferences/demo-code')
            ->assertRedirect('/preferences/demo-code')
            ->assertSessionHas('opted_out', true);

        $this->post('/report/demo-code', ['reason' => ''])
            ->assertSessionHasErrors('reason');

        $this->post('/report/demo-code', [
            'reason' => 'unwanted_contact',
            'note' => 'Please block future emails.',
        ])
            ->assertRedirect('/report/demo-code')
            ->assertSessionHas('reported', true);
    }
}
