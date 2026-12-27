<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UsernameReminder extends Notification
{
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('اسم المستخدم الخاص بك')
            ->greeting('مرحبًا '.$notifiable->name)
            ->line('اسم المستخدم لحسابك هو: '.$notifiable->username)
            ->action('تسجيل الدخول', route('login'))
            ->line('إذا لم تطلب ذلك فتجاهل الرسالة.')
            ->salutation('فريق '.config('app.name'));
    }
}
