<?php

namespace App\Jobs;

use App\Models\Inquiry;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendInquiryToFormSubmit implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [30, 120];

    /**
     * The inquiry is serialized as a snapshot on purpose: the email should
     * still go out even if the visitor's row is later deleted from the admin.
     */
    public function __construct(
        public Inquiry $inquiry,
        public string $type,
    ) {}

    public function handle(): void
    {
        $endpoint = match ($this->type) {
            'Quote Request' => config('services.formsubmit.quote_endpoint'),
            'Rental/Hiring Request' => config('services.formsubmit.rentals_endpoint'),
            default => config('services.formsubmit.operations_endpoint'),
        };

        if (!$endpoint) {
            throw new \RuntimeException('FormSubmit endpoint is not configured.');
        }

        Http::timeout(10)
            ->retry(2, 250)
            ->withHeaders([
                'User-Agent' => 'PrometricsConstructionHub/1.0',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            ])
            ->asForm()
            ->post($endpoint, [
                'Name' => $this->inquiry->name,
                'Email' => $this->inquiry->email,
                'Phone' => $this->inquiry->phone ?: 'N/A',
                'Inquiry Type' => $this->type,
                'Subject' => $this->inquiry->subject ?: $this->type,
                'Message' => $this->inquiry->message,
                '_subject' => 'PCH ' . $this->type . ': ' . ($this->inquiry->subject ?: 'Website Submission'),
                '_captcha' => 'false',
                '_template' => 'table',
                '_autoresponse' => 'Thank you for contacting Prometrics Construction Hub. We received your request and our team will contact you shortly.',
            ])
            ->throw();
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('FormSubmit inquiry delivery failed permanently: ' . $exception->getMessage(), [
            'inquiry_id' => $this->inquiry->id,
            'type' => $this->type,
        ]);
    }
}
