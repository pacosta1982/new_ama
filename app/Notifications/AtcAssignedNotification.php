<?php

namespace App\Notifications;

use App\Models\AtcAssignment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AtcAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public AtcAssignment $assignment
    ) {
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
        $applicant = $this->assignment->formulario;
        $entity = $this->assignment->constructionEntity;

        return (new MailMessage)
            ->subject('Nueva Asignación de Beneficiario - ' . $applicant->postulante_nombre)
            ->greeting('¡Hola ' . $entity->name . '!')
            ->line('Se le ha asignado un nuevo beneficiario para atención.')
            ->line('**Detalles del Beneficiario:**')
            ->line('Nombre: ' . $applicant->postulante_nombre)
            ->line('CI: ' . $applicant->postulante_ci)
            ->line('Teléfono: ' . ($applicant->postulante_telefono ?? 'No especificado'))
            ->line('Dirección: ' . ($applicant->inmueble_direccion ?? 'No especificada'))
            ->line('Municipio: ' . ($applicant->inmueble_municipio ?? 'No especificado'))
            ->when($this->assignment->descripcion, function ($message) {
                return $message->line('**Observaciones:** ' . $this->assignment->descripcion);
            })
            ->action('Ver Detalles del Beneficiario', route('applicants.show', $applicant))
            ->line('Por favor, proceda con la atención correspondiente.')
            ->salutation('Saludos cordiales, ' . config('app.name'));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'assignment_id' => $this->assignment->id,
            'applicant_id' => $this->assignment->formulario_id,
            'applicant_name' => $this->assignment->formulario->postulante_nombre,
        ];
    }
}
