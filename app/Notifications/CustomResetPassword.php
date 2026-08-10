<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CustomResetPassword extends Notification
{
    use Queueable;

    /**
     * Password reset token.
     */
    protected string $token;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $token)
    {
        $this->token = $token;
    }

    /**
     * Get the notification's delivery channels.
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
        /*
        |--------------------------------------------------------------------------
        | Get user's school
        |--------------------------------------------------------------------------
        */

        $school = $notifiable->student?->school;

        /*
        |--------------------------------------------------------------------------
        | Password reset URL
        |--------------------------------------------------------------------------
        */

        $resetUrl = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | School Logo
        |--------------------------------------------------------------------------
        */

        $logoUrl = null;

        if ($school && method_exists($school, 'getLogoUrl')) {
            $logoUrl = $school->getLogoUrl();
        } elseif ($school && !empty($school->logo)) {

            /*
             * If logo is already a complete URL,
             * use it directly.
             */

            if (
                str_starts_with($school->logo, 'http://') ||
                str_starts_with($school->logo, 'https://')
            ) {
                $logoUrl = $school->logo;
            } else {
                $logoUrl = asset('storage/' . ltrim($school->logo, '/'));
            }
        }

        /*
        |--------------------------------------------------------------------------
        | User Name
        |--------------------------------------------------------------------------
        */

        $userName = $notifiable->name
            ?? $notifiable->email
            ?? 'User';

        /*
        |--------------------------------------------------------------------------
        | Expiration
        |--------------------------------------------------------------------------
        */

        $expirationMinutes = config(
            'auth.passwords.users.expire',
            60
        );

        /*
        |--------------------------------------------------------------------------
        | Email
        |--------------------------------------------------------------------------
        */

        return (new MailMessage)
            ->subject(
                ($school?->name ?? config('app.name'))
                . ' - Reset Your Password'
            )
            ->from(
                config('mail.from.address'),
                $school?->name ?? config('mail.from.name')
            )
            ->view('emails.reset-password', [
                'user' => $notifiable,
                'name' => $userName,
                'school' => $school,
                'token' => $this->token,
                'email' => $notifiable->getEmailForPasswordReset(),
                'resetUrl' => $resetUrl,
                'logoUrl' => $logoUrl,
                'expirationMinutes' => $expirationMinutes,
            ]);
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [];
    }
}
