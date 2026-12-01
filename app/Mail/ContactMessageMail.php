<?php

namespace App\Mail;

use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMessageMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Contact form payload.
     *
     * @var array
     */
    public array $contactData;

    /**
     * Create a new message instance.
     *
     * @param array $contactData
     */
    public function __construct(array $contactData)
    {
        $this->contactData = $contactData;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $storeName = Setting::get('brand_name', Setting::get('store_name', config('app.name', 'Portman Dairy & Agro')));
        $fromEmail = Setting::get('send_from') ?: (Setting::get('mail_address') ?: (Setting::get('email') ?: config('mail.from.address')));
        $subject = '[Contact Inquiry] ' . (!empty($this->contactData['subject']) ? $this->contactData['subject'] : 'New Contact Form Submission') . ' - ' . $storeName;

        $envelope = new Envelope(
            from: new Address($fromEmail, $storeName),
            subject: $subject,
        );

        if (!empty($this->contactData['email']) && filter_var($this->contactData['email'], FILTER_VALIDATE_EMAIL)) {
            $envelope->replyTo = [
                new Address($this->contactData['email'], $this->contactData['name'] ?? 'Website Visitor'),
            ];
        }

        return $envelope;
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $storeName = Setting::get('brand_name', Setting::get('store_name', config('app.name', 'Portman Dairy & Agro')));
        $storeEmail = Setting::get('email', Setting::get('mail_address', config('mail.from.address')));
        $storePhone = Setting::get('phone', '');
        $storeAddress = Setting::get('address', '');

        return new Content(
            view: 'emails.contact-message',
            with: [
                'data'         => $this->contactData,
                'storeName'    => $storeName,
                'storeEmail'   => $storeEmail,
                'storePhone'   => $storePhone,
                'storeAddress' => $storeAddress,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
