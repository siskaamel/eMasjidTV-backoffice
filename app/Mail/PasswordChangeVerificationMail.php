<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordChangeVerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string $token
    ) {}

    public function build()
    {
        $url = route('account.password.verify', ['token' => $this->token]);

        return $this->subject('Verifikasi Ganti Password - Portal Manajemen')
            ->view('emails.password-change')
            ->with([
                'url' => $url,
                'name' => $this->user->name,
            ]);
    }
}