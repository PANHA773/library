<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\ContactMessage;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;
    // or use it if you want isolated testing. Let's not use it here to avoid clearing the user's local db,
    // but instead delete the specific tested record afterwards or assert database has it.
    
    public function test_contact_page_loads_successfully()
    {
        $response = $this->get('/contact');
        $response->assertStatus(200);
        $response->assertSee('Contact');
    }

    public function test_contact_form_validation()
    {
        // JSON request expects 422 and validation messages
        $response = $this->postJson('/contact', [
            'name' => '',
            'email' => 'invalid-email',
            'subject' => '',
            'message' => '',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'email', 'subject', 'message']);
    }

    public function test_contact_form_successful_submission()
    {
        $testData = [
            'name' => 'John Doe Test',
            'email' => 'johndoe@example.com',
            'subject' => 'Integration Test Subject',
            'message' => 'This is a test message to verify dynamic contact page submission.',
        ];

        $response = $this->postJson('/contact', $testData);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'John Doe Test',
            'email' => 'johndoe@example.com',
            'subject' => 'Integration Test Subject',
        ]);

        // Clean up test data
        ContactMessage::where('email', 'johndoe@example.com')->delete();
    }
}
