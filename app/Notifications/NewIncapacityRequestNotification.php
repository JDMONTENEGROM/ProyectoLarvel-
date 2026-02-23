<?php

namespace App\Notifications;

use App\Models\IncapacityRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewIncapacityRequestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public IncapacityRequest $incapacityRequest)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nueva Solicitud de Incapacidad: '.$this->incapacityRequest->employee_name)
            ->line('Se ha registrado una nueva solicitud de incapacidad médica.')
            ->line('Empleado: '.$this->incapacityRequest->employee_name)
            ->line('ID Empleado: '.$this->incapacityRequest->employee_id)
            ->line('Fecha de Inicio: '.$this->incapacityRequest->start_date)
            ->line('Fecha de Fin: '.$this->incapacityRequest->end_date)
            ->line('Tipo: '.$this->incapacityRequest->incapacity_type)
            ->action('Ver Solicitud', route('incapacity-requests.index'))
            ->line('Gracias por usar nuestra aplicación.');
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
