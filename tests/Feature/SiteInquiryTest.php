<?php

namespace Tests\Feature;

use App\Jobs\SendInquiryToFormSubmit;
use App\Models\Inquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class SiteInquiryTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_loads_and_submits(): void
    {
        Http::fake();

        $this->get('/contact')->assertStatus(200);

        $payload = [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '08012345678',
            'subject' => 'General Consultation',
            'message' => 'Hello, I would like to schedule a consultation.',
        ];

        $this->post('/contact', $payload)
            ->assertStatus(302)
            ->assertSessionHas('success');

        $this->assertDatabaseHas('inquiries', $payload);
        Http::assertSent(fn ($request) => str_contains($request->url(), 'formsubmit.co/operations@prometricsconstructionhub.com'));
    }

    public function test_quote_page_loads_and_submits(): void
    {
        Http::fake();

        $this->get('/quote')->assertStatus(200);

        $payload = [
            'name' => 'John Construction',
            'email' => 'john@const.com',
            'phone' => '08123456789',
            'company' => 'Build Co',
            'project_type' => 'Commercial Construction',
            'budget_range' => 'NGN 20 Million - NGN 50 Million',
            'timeline' => '1 to 3 Months',
            'location' => 'Lagos Mainland',
            'services' => ['Bricklaying', 'Roofing', 'Plumbing'],
            'message' => 'We need a 2-story office space constructed.',
        ];

        $this->post('/quote', $payload)
            ->assertStatus(302)
            ->assertSessionHas('success');

        $inquiry = Inquiry::first();
        $this->assertNotNull($inquiry);
        $this->assertEquals('John Construction', $inquiry->name);
        $this->assertEquals('john@const.com', $inquiry->email);
        $this->assertEquals('08123456789', $inquiry->phone);
        $this->assertEquals('Quote Request: Commercial Construction', $inquiry->subject);
        $this->assertStringContainsString('Project Scope & Details:', $inquiry->message);
        $this->assertStringContainsString('We need a 2-story office space constructed.', $inquiry->message);
        $this->assertStringContainsString('Project Type: Commercial Construction', $inquiry->message);
        $this->assertStringContainsString('Estimated Budget: NGN 20 Million - NGN 50 Million', $inquiry->message);
        $this->assertStringContainsString('Selected Services: Bricklaying, Roofing, Plumbing', $inquiry->message);
        $this->assertStringContainsString('Company Name: Build Co', $inquiry->message);

        Http::assertSent(fn ($request) => str_contains($request->url(), 'formsubmit.co/quote@prometricsconstructionhub.com'));
    }

    public function test_rentals_page_loads_and_submits(): void
    {
        Http::fake();

        $this->get('/rentals')->assertStatus(200);

        $payload = [
            'name' => 'Bob Builder',
            'email' => 'bob@builder.com',
            'phone' => '08099887766',
            'company' => 'Bob Builders Ltd',
            'location' => 'Sabo Yaba',
            'duration' => 5,
            'message_type' => 'CAT 336 Excavator',
            'message' => 'We need an excavator for site clearing.',
        ];

        $this->post('/rentals', $payload)
            ->assertStatus(302)
            ->assertSessionHas('success');

        $this->assertDatabaseHas('inquiries', [
            'name' => 'Bob Builder',
            'email' => 'bob@builder.com',
            'phone' => '08099887766',
            'subject' => 'Rental/Hiring Request: CAT 336 Excavator',
        ]);

        Http::assertSent(fn ($request) => str_contains($request->url(), 'formsubmit.co/rentals@prometricsconstructionhub.com'));
    }

    public function test_honeypot_blocks_spam_submissions(): void
    {
        Http::fake();

        $this->from('/contact')->post('/contact', [
            'name' => 'Spam Bot',
            'email' => 'spam@example.com',
            'phone' => '08012345678',
            'subject' => 'Spam',
            'message' => 'This should not be accepted.',
            'website' => 'https://bad.example',
        ])->assertSessionHasErrors('website');

        $this->assertDatabaseCount('inquiries', 0);
        Http::assertNothingSent();
    }

    public function test_inquiry_delivery_is_dispatched_as_queued_job(): void
    {
        Http::fake();
        Queue::fake();

        $this->post('/contact', [
            'name' => 'Queued Sender',
            'email' => 'queued@example.com',
            'subject' => 'Queue Check',
            'message' => 'Delivery should be queued, not synchronous.',
        ])->assertStatus(302)->assertSessionHas('success');

        $inquiry = Inquiry::where('email', 'queued@example.com')->firstOrFail();

        Queue::assertPushed(
            SendInquiryToFormSubmit::class,
            fn (SendInquiryToFormSubmit $job) => $job->inquiry->is($inquiry) && $job->type === 'General Inquiry'
        );
        Http::assertNothingSent();
    }

    public function test_contact_rejects_invalid_payload(): void
    {
        Queue::fake();

        $this->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'message' => '',
        ])->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('inquiries', 0);
        Queue::assertNothingPushed();
    }
}
