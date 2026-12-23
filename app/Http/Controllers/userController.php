<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class userController extends Controller
{
    public function login_view()
    {
        return view('user.login');
    }


    public function login(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:10',
        ]);

        $user = DB::table('users')
            ->where('email', $data['email'])
            ->first();

        if ($user) {
            return redirect()->route('home')->with(
                'error',
                'This email is already registered. Please login.'
            );

        }

        $token = Str::random(64);

        DB::table('pending_users')
            ->where('email', $data['email'])
            ->delete();

        DB::table('pending_users')->insert([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'token' => hash('sha256', $token),
            'expires_at' => now()->addHours(24),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $verificationUrl = route('verify.email', [
            'token' => $token
        ]);
        try {

            Mail::raw(
                "Hello {$data['name']},
                 Thank you for registering.
                 Please click the link below to verify your email address:
                    {$verificationUrl}
                    This link will expire after 24 hours.
                    If you did not request this registration, please ignore this email.
                    Thank you!",
                function ($message) use ($data) {
                    $message->to($data['email'])->subject('Verify Your Email Address');
                }
            );

        } catch (\Exception $e) {
            DB::table('pending_users')
                ->where('email', $data['email'])
                ->delete();
            return back()->with(
                'error',
                'Email could not be sent. Please try again.'
            );
        }

        return back()->with(
            'success',
            'Verification link has been sent to your email!'
        );
    }



  
    public function verify_email($token)
    {
        $pendingUser = DB::table('pending_users')
            ->where('token', hash('sha256', $token))
            ->first();

        if (!$pendingUser) {
            return redirect('/login')->with(
                'error',
                'Invalid verification link.'
            );
        }
        if (now()->greaterThan($pendingUser->expires_at)) {

            DB::table('pending_users')
                ->where('id', $pendingUser->id)
                ->delete();

            return redirect('/login')->with(
                'error',
                'Verification link has expired. Please register again.'
            );
        }

        DB::transaction(function () use ($pendingUser) {

            $exists = DB::table('users')
                ->where('email', $pendingUser->email)
                ->exists();

            if (!$exists) {

                DB::table('users')->insert([
                    'name' => $pendingUser->name,
                    'email' => $pendingUser->email,
                    'phone' => $pendingUser->phone,
                    'email_verified_at' => now(),
                    'remember_token' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('pending_users')
                ->where('id', $pendingUser->id)
                ->delete();
        });

        session([
            'user_login' => true,
            'user_id' => DB::table('users')
                ->where('email', $pendingUser->email)
                ->value('id'),

            'user_name' => $pendingUser->name
        ]);

        return redirect()->route('home')->with(
            'success',
            'Email verified successfully! Registration completed.'
        );
    }

    public function logout()
{
    session()->flush();

    return redirect()->route('login');
}

}
