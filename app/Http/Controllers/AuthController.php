<?php

namespace App\Http\Controllers;

use App\Mail\LoginOtpMail;
use App\Models\Bus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    private const OTP_MINUTES = 10;

    private const OTP_ATTEMPTS = 5;

    public function home()
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        return redirect(Auth::user()->role === 'admin' ? '/admin/dashboard' : '/user/dashboard');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // An address that was never verified can register again.
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:191', Rule::unique('users')->where('is_verified', true)],
            'password' => 'required|string|min:8',
        ]);

        $user = User::firstOrNew(['email' => $data['email']]);
        $user->name = $data['name'];
        $user->password = $data['password'];
        $user->role = 'user';
        $user->is_verified = false;
        $user->save();

        $otp = (string) random_int(100000, 999999);

        session(['otp' => [
            'user_id' => $user->id,
            'hash' => Hash::make($otp),
            'expires' => now()->addMinutes(self::OTP_MINUTES)->timestamp,
            'attempts' => 0,
        ]]);

        Mail::to($user->email)->send(new LoginOtpMail($otp));

        return redirect('/verify-otp')->with('success', 'We sent a code to your email.');
    }

    public function showOtpForm()
    {
        return session()->has('otp') ? view('auth.verify_otp') : redirect('/register');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);

        $pending = session('otp');

        if (! $pending || now()->timestamp > $pending['expires'] || $pending['attempts'] >= self::OTP_ATTEMPTS) {
            session()->forget('otp');

            return redirect('/register')->withErrors(['otp' => 'That code has expired. Please register again.']);
        }

        if (! Hash::check($request->otp, $pending['hash'])) {
            session(['otp.attempts' => $pending['attempts'] + 1]);

            return back()->withErrors(['otp' => 'Incorrect code.']);
        }

        $user = User::findOrFail($pending['user_id']);
        $user->is_verified = true;
        $user->email_verified_at = now();
        $user->save();

        session()->forget('otp');

        return redirect('/login')->with('success', 'Account verified. You can sign in now.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (! Auth::validate($credentials)) {
            return back()->withErrors(['email' => 'Invalid email or password.'])->onlyInput('email');
        }

        if (! Auth::attempt($credentials + ['is_verified' => true])) {
            return back()->withErrors(['email' => 'Please verify your account first.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return $this->home();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function userDashboard(Request $request)
    {
        return view('dashboard.user', [
            'user' => $request->user(),
            'buses' => Bus::with('driver')->orderBy('departure_time')->get(),
            'bookings' => $request->user()->bookings()->get()->keyBy('bus_id'),
        ]);
    }

    public function adminDashboard(Request $request)
    {
        return view('dashboard.admin', [
            'admin' => $request->user(),
            'buses' => Bus::with('driver')->orderBy('departure_time')->get(),
        ]);
    }
}
