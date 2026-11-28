<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AapulkiDynamicTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_seeded_dynamic_content(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('आपुलकी');
        $response->assertSee('श्री. मनोज नारायण दांडेकर');
        $response->assertSee('चिपळूण पूर मदत अभियान');
        $response->assertSee('शिक्षण व व्यावसायिक प्रशिक्षण');
    }

    public function test_visitor_can_submit_inquiry(): void
    {
        $response = $this->post('/inquiries', [
            'name' => 'राहुल कुलकर्णी',
            'phone' => '9876543210',
            'email' => 'rahul@example.com',
            'type' => 'contact',
            'message' => 'मदत कार्यात सहभागी व्हायचे आहे.',
        ]);

        $response->assertRedirect('/#contact');
        $this->assertDatabaseHas('inquiries', [
            'name' => 'राहुल कुलकर्णी',
            'phone' => '9876543210',
            'type' => 'contact',
        ]);
    }

    public function test_admin_routes_require_authentication_and_work_when_logged_in(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/admin')->assertRedirect('/admin/login');

        $admin = User::where('email', 'admin@aapulkipune.org')->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/settings')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/slides')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/programs')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/campaigns')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/trustees')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/gallery')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/inquiries')->assertStatus(200);
    }
}

