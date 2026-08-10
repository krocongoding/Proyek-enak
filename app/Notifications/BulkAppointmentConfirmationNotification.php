<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;

class BulkAppointmentConfirmationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @param Collection<int, Appointment> $appointments
     */
    public function __construct(
        public Collection $appointments,
    )
    {
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $mailMessage = (new MailMessage)
            ->subject('Appointments Confirmed - Twins Salon 🎉')
            ->from('TwinSalon@twinsalon.my.id')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Your appointments have been confirmed! Here are the details:');

        // Total pembayaran
        $totalAmount = $this->appointments->sum('total');

        foreach ($this->appointments as $appointment) {
            $appointment->loadMissing('service', 'location', 'timeSlot');

            $mailMessage->line('---')
                ->line('🧾 Code: ' . $appointment->appointment_code)
                ->line('💇 Service: ' . ($appointment->service?->name ?? 'N/A'))
                ->line('📅 Date: ' . $appointment->date)
                ->line('⏰ Time: ' . $appointment->start_time . ' - ' . $appointment->end_time)
                ->line('📍 Seat: ' . ($appointment->location?->name ?? 'N/A'))
                ->line('💰 Price: IDR ' . number_format($appointment->total, 0, ',', '.'));
        }

        $mailMessage->line('---')
            ->line('Total Payment: IDR ' . number_format($totalAmount, 0, ',', '.'))
            ->action('View Your Appointments', route('dashboard') . '?search=' . $this->appointments->first()->appointment_code)
            ->line('Thank you for using Twins Salon! We hope to see you again soon.');

        return $mailMessage;
    }

    public function toArray($notifiable): array
    {
        return [];
    }
}

