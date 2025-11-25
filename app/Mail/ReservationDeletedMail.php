<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use URL;

class ReservationDeletedMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $manageUrl;
    public string $action = 'deleted';

    /**
     * Create a new message instance.
     */
    public function __construct(public Reservation $reservation)
    {
        $this->manageUrl = URL::temporarySignedRoute(
            'reservation.manage',
            $this->reservation->start_time,
            ['reservation' => $reservation->id]
        );
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('mail.reservation_deleted_subject'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.reservation',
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
