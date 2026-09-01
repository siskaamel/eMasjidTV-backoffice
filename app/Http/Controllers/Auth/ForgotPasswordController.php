<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class ForgotPasswordController extends Controller
{
    public function showForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email'=> ['required', 'email']
        ]);

        $user = DB::table('users')
            ->where('email', $request->email)
            ->first();

        if (!$user){
            return back()->withErrors([
                'email'=> 'Email tidak ditemukan.'
            ]);
        }

        $token = Str::random(60);

        DB::table('password_reset_tokens')->updateOrInsert(
            [
                'email' => $request->email
            ],
            [
                'token'=> Hash::make($token),
                'created_at'=> Carbon::now()
            ]
        );

        $resetLink = url('/reset-password/'.$token.'?email='.urlencode($request->email));

        Mail::raw(
            "Klik link berikut untuk reset password:\n\n". $resetLink,
            function ($message) use ($request){
                $message
                    ->to($request->email)
                    ->subject('Reset Password');
            }
        );

        return back()->with(
            'status',
            'Link reset password telah dikirim. Silahkan cek email anda.'
        );
    }
}