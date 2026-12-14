<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Storefront\PhoneNumber;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function loginForm(): View { return view('storefront.auth.login'); }
    public function registerForm(): View { return view('storefront.auth.register'); }
    public function forgotForm(): View { return view('storefront.auth.forgot-password'); }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'string', 'max:190'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $login = trim($data['login']);
        $normalizedPhone = PhoneNumber::normalize($login);
        $user = User::query()->where('email', mb_strtolower($login))
            ->orWhere('phone', $normalizedPhone)->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return back()->withErrors(['login' => 'اطلاعات ورود صحیح نیست.'])->onlyInput('login');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $adminEmail = mb_strtolower(trim((string) $user->email));
        $adminEmails = config('storefront_admin.emails', []);
        $isStoreAdmin = $user->hasVerifiedEmail()
            && $adminEmail !== ''
            && in_array($adminEmail, $adminEmails, true);

        if ($isStoreAdmin) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'با موفقیت وارد پنل مدیریت رزهوم شدی.');
        }

        $intendedPath = parse_url((string) $request->session()->get('url.intended'), PHP_URL_PATH);
        if (is_string($intendedPath) && str_starts_with($intendedPath, '/admin')) {
            $request->session()->forget('url.intended');
        }

        return redirect()->intended(route('storefront.account.index'))
            ->with('success', 'با موفقیت وارد حساب کاربری شدی.');
    }

    public function register(Request $request)
    {
        $request->merge(['phone' => PhoneNumber::normalize((string) $request->input('phone'))]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['nullable', 'email', 'max:190', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:24', 'regex:/^09\d{9}$/', 'unique:users,phone'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
        ]);

        $user = new User();
        $user->forceFill([
            'name' => trim($data['name']),
            'email' => isset($data['email']) ? mb_strtolower($data['email']) : null,
            'phone' => PhoneNumber::normalize($data['phone']),
            'password' => Hash::make($data['password']),
        ])->save();

        if ($user->email) {
            event(new Registered($user));
        }
        Auth::login($user);
        $request->session()->regenerate();

        if ($user->email) {
            return redirect()->route('verification.notice')
                ->with('success', 'حساب ساخته شد. برای فعال‌سازی کامل ایمیل، لینک ارسال‌شده را تأیید کن.');
        }

        return redirect()->intended(route('storefront.account.index'))->with('success', 'حساب کاربری با موفقیت ساخته شد.');
    }

    public function sendResetLink(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:190']]);
        $status = Password::sendResetLink(['email' => mb_strtolower($data['email'])]);

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', 'راهنمای بازیابی رمز عبور به ایمیل شما ارسال شد.')
            : back()->withErrors(['email' => __($status)]);
    }

    public function resetForm(Request $request, string $token): View
    {
        return view('storefront.auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
        ]);

        $status = Password::reset($data, function (User $user, string $password): void {
            $user->forceFill(['password' => Hash::make($password)])->save();
            $user->setRememberToken(Str::random(60));
            $user->save();
        });

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'رمز عبور با موفقیت تغییر کرد؛ حالا وارد حساب شو.')
            : back()->withErrors(['email' => __($status)]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('storefront.home')->with('success', 'از حساب کاربری خارج شدی.');
    }

}
