<?php

namespace App\Http\Controllers\Auth;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class ResetPasswordController extends Controller
{

    public function showForm(Request $request, $token)
    {
        return view('auth.reset-password',[
            'token'=> $token,
            'email'=> $request->email
        ]);
    }


    public function reset(Request $request)
    {

        $request->validate([
            'email'=>['required', 'email'],
            'password'=> ['required', 'confirmed', 'min:8']
        ]);



        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();



        if (!$record){

            return back()->withErrors([
                'email'=> 'Token reset password tidak ditemukan'
            ]);

        }



        DB::table('users')
            ->where('email', $request->email)
            ->update([
                'password'=>Hash::make($request->password)
            ]);



        DB::table('password_reset_tokens')
            ->where('email',$request->email)
            ->delete();



        return redirect('/login-admin')
            ->with('status', 'Password berhasil diubah.');

    }

}