<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AapulkiDynamicTest extends TestCase
{
    use RefreshDatabase;

    public function test_marathi_and_english_homepages_render_complete_localized_content(): void
    {
        $this->seed(DatabaseSeeder::class);

        $mr = $this->get('/');
        $mr->assertStatus(200);
        $mr->assertSee('आपुलकी');
        $mr->assertSee('<span class="title-highlight">"आपुलकी"</span>', false);
        $mr->assertSee('<strong>पुनर्वसन, शिक्षण आणि स्वावलंबनासाठी</strong>', false);
        $mr->assertSee('श्री. मनोज नारायण दांडेकर');
        $mr->assertSee('चिपळूण पूर मदत अभियान');
        $mr->assertSee('शिक्षण व व्यावसायिक प्रशिक्षण');

        $en = $this->get('/en');
        $en->assertStatus(200);
        $en->assertSee('Change is Possible.');
        $en->assertSee('Shri Manoj Narayan Dandekar');
        $en->assertSee('Rebuilding Dalvatane Village in Konkan After Devastating Floods');
        $en->assertSee('Education &amp; Vocational Training', false);
    }

    public function test_gallery_pages_render_and_filter_in_both_languages(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/gallery')
            ->assertStatus(200)
            ->assertSee('लाभार्थी विद्यार्थ्यांचे कौतुक व सन्मान');

        $this->get('/gallery?category=' . urlencode('विद्यार्थी सन्मान'))
            ->assertStatus(200)
            ->assertSee('लाभार्थी विद्यार्थ्यांचे कौतुक व सन्मान');

        $this->get('/en/gallery')
            ->assertStatus(200)
            ->assertSee('Felicitation of Beneficiary Students');

        $this->get('/en/gallery?category=' . urlencode('Student Felicitation'))
            ->assertStatus(200)
            ->assertSee('Felicitation of Beneficiary Students');
    }

    public function test_visitor_can_submit_inquiry_in_either_language(): void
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

        $enResponse = $this->post('/en/inquiries', [
            'name' => 'Rahul Kulkarni',
            'phone' => '9876543211',
            'type' => 'donation_receipt',
            'transaction_id' => 'UPI12345',
        ]);

        $enResponse->assertRedirect('/en#contact');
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
