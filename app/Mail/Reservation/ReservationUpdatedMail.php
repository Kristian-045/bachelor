<?php

namespace App\Mail\Reservation;

use App\Models\Group;
use App\Models\Guest;
use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReservationUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public ?string $manageUrl = null;

    public string $action = 'updated';

    /**
     * Create a new message instance.
     */
    public function __construct(public Reservation $reservation, public ?string $plain_token = null)
    {
        if ($this->reservation->reserver instanceof Guest && ! $this->plain_token) {
            $this->manageUrl = null;
        } else {
            $this->manageUrl = route('reservation.view', [
                'reservation' => $this->reservation,
                'token' => $this->plain_token,
            ]);
        }
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('mail.reservation_updated_subject'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $view = $this->reservation->reserver instanceof Group
            ? 'mail.reservation-group'
            : 'mail.reservation';

        return new Content(
            markdown: $view,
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
