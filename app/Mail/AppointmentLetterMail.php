<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentLetterMail extends Mailable
{
    use Queueable, SerializesModels;
    public $candidate_name;
    /**
     * Create a new message instance.
     */
    public function __construct()
    {
        $this->candidate_name = $candidate_name;
    }

    public function build()
    {
        // Render PDF from Blade view
        $pdf = PDF::loadView('pdf.appointment', [
            'candidate_name' => $this->candidate_name,
        ]);

        return $this->subject('Your Appointment Letter')
            ->markdown('emails.appointment') // This can be a basic "you got hired" email
            ->attachData($pdf->output(), 'Appointment_Letter.pdf', [
                'mime' => 'application/pdf',
            ]);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Appointment Letter Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.appointment',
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
