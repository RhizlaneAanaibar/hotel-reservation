<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Reservation; // Had l-import s7i7!

class ReservationConfirmee extends Notification
{
    use Queueable;

    // 1. Déclarer l-type dial l-property bch Intelephense may-ghvothch
    protected Reservation $reservation;

    // 2. Type-hinting f l-constructeur
    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    /**
     * BEDDELNA SMITNA MN toArray l via (HNA FIN KAN L-ERROR)
     */
    public function via($notifiable): array
    {
        return ['mail'];
    }

    /**
     * Envoi de l'e-mail dynamique au client connecté.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail(mixed $notifiable): MailMessage
    {
        // 1. L-chemin safe fin m-sauvardi l-PDF dial l-reservation
        $pdfPath = storage_path('app/reservation_' . $this->reservation->id . '.pdf');

        // 2. Laravel automatically ghadi y-sifet l l-email dial had l-client exact ($notifiable->email)
        $email = (new MailMessage)
                    ->subject('Confirmation de votre Réservation - Système Hôtel')
                    ->greeting('Bonjour ' . $notifiable->name . ',')
                    ->line('Votre réservation a été enregistrée avec succès !')
                    ->line('Numéro de réservation : #' . $this->reservation->id)
                    ->line('Vous trouverez ci-joint le récapitulatif en format PDF.');

        // 3. Ila l-PDF m-gadd f l-folder, n-attachioh dynamic
        if (file_exists($pdfPath)) {
            $email->attach($pdfPath, [
                'as'   => 'votre_reservation.pdf',
                'mime' => 'application/pdf',
            ]);
        }

        return $email;
    }
}