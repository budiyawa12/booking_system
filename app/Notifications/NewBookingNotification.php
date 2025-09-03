<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;


class NewBookingNotification extends Notification
{
    use Queueable;

    protected $booking;

    /**
     * Create a new notification instance.
     */
    public function __construct(Booking $booking)
    {
        $this->booking = $booking->load('timeSlots', 'user');
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database']; // simpan ke tabel notifications
        // return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    // public function toMail(object $notifiable): MailMessage
    // {
    //     return (new MailMessage)
    //                 ->line('The introduction to the notification.')
    //                 ->action('Notification Action', url('/'))
    //                 ->line('Thank you for using our application!');
    // }

    public function toDatabase(object $notifiable): array
    {
        // Gabungkan semua jam
        $slots = $this->booking->timeSlots->map(function ($slot) {
            return "{$slot->start_time}-{$slot->end_time}";
        })->join(', ');

        // Ambil harga dari slot pertama saja (jika mau tampilkan harga tunggal)
        $firstSlot = $this->booking->timeSlots->first();

        return [
            'message'        => "Booking baru oleh {$this->booking->user->name} pada {$this->booking->date} ($slots)",
            'booking_id'     => $this->booking->id,
            'user_id'        => $this->booking->user_id,
            'date'           => $this->booking->date,
            'time_slots'     => $slots,
            'price_resident' => $firstSlot ? $firstSlot->price_resident : null,
            'price_public'   => $firstSlot ? $firstSlot->price_public : null,
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
