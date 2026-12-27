<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordLink extends ResetPassword
{
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('استرجاع كلمة السر')
            ->greeting('مرحبًا '.$notifiable->name)
            ->line('وصلنا طلب لتغيير كلمة السر لحسابك. اسم المستخدم الخاص بك: '.$notifiable->username)
            ->action('تعيين كلمة سر جديدة', $this->resetUrl($notifiable))
            ->line('ينتهي الرابط خلال '.config('auth.passwords.users.expire').' دقيقة.')
            ->line('إذا لم تطلب ذلك فتجاهل الرسالة، ولن يتغير شيء.')
            ->salutation('فريق '.config('app.name'));
    }
}
