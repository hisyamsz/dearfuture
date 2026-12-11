<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminConsoleRoutesTest extends TestCase
{
    public function test_all_admin_routes_render_flat_content_blind_console(): void
    {
        $routes = [
            '/admin/login',
            '/admin',
            '/admin/deliveries',
            '/admin/deliveries?status=failed',
            '/admin/deliveries?status=canceled',
            '/admin/moderation',
            '/admin/settings',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200, "Failed asserting 200 OK for {$uri}");
            $response->assertDontSee('paper-ground.png');
            $response->assertDontSee('suminagashi-ink.png');
            $response->assertDontSee('wax-seal-crimson.png');
            $response->assertDontSee('To me on my 30th birthday');
            $response->assertDontSee('Dear future me');
        }
    }

    public function test_admin_login_validates_and_redirects_to_dashboard(): void
    {
        $this->post('/admin/login', [
            'email' => 'not-an-email',
            'password' => '',
        ])->assertSessionHasErrors(['email', 'password']);

        $this->post('/admin/login', [
            'email' => 'ops@dearfuture.internal',
            'password' => 'secret-password',
        ])->assertRedirect('/admin');
    }

    public function test_admin_deliveries_filter_renders_empty_state_gracefully(): void
    {
        $this->get('/admin/deliveries?status=failed')
            ->assertStatus(200)
            ->assertSee('DF-3M7K-81C')
            ->assertDontSee('DF-6R2P-19F');
    }
}
