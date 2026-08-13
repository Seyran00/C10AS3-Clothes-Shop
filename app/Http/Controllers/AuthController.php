<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }
    public function login(Request $request)
    {
        $request->validate([
            'phone' => ['required', 'string'],
        ]);

        $code = rand(100000, 9999999);

        $user = User::firstOrCreate(['phone' => $request->phone]);
        $user->update([
            'verification_code' => $code,
            'code_expires_at' => Carbon::now()->addMinutes(2),
        ]);

        session(['auth_phone' => $request->phone, 'test_code' => $code]);

        return redirect()->route('login.verify.show')->with('success', 'Verification code has been sent.');
    }
    public function showVerify()
    {
        if (!session('auth_phone')) {
            return redirect()->route('login');
        }
        return view('auth.verify');
    }

    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string'],
        ]);

        $phone = session('auth_phone');
        $user = User::where('phone', $phone)->first();

        if (!$user || $user->verification_code !== $request->code) {
            return back()->withErrors(['code' => 'Kody ýalňyş girdiz!']);
        }

        if (Carbon::now()->gt($user->code_expires_at)) {
            return back()->withErrors(['code' => 'Kodyň 2 minutlyk wagty ötdi! Täzeden kod alyň.']);
        }

        $user->update([
            'verification_code' => null,
            'code_expires_at' => null,
        ]);

        Auth::login($user);

        if (empty($user->name)) {
            return redirect()->route('profile.complete.show');
        }

        return redirect()->route('home');
    }
    public function showCompleteProfile()
    {
        return view('auth.complete-profile');
    }

    public function storeProfile(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $user = User::find(Auth::id());
        $user->name = $request->name;
        $user->save();
        Auth::login($user, true);

        return redirect()->route('home');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        session()->forget(['auth_phone', 'test_code']);

        return redirect()->route('login');
    }
}