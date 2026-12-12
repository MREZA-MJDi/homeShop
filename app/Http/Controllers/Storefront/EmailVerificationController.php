<?php
namespace App\Http\Controllers\Storefront;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
class EmailVerificationController extends Controller
{
    public function notice(): View|RedirectResponse
    {
        return request()->user()->hasVerifiedEmail()
            ? redirect()->intended(route('storefront.account.index'))
            : view('storefront.auth.verify-email');
    }
    public function verify(EmailVerificationRequest $request): RedirectResponse
    {
        if (!$request->user()->hasVerifiedEmail()) {
            $request->fulfill();
        }
        return redirect()->intended(route('storefront.account.index'))
            ->with('success', 'نشانی ایمیل با موفقیت تأیید شد.');
    }
    public function send(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('storefront.account.index'));
        }
        $request->user()->sendEmailVerificationNotification();
        return back()->with('success', 'لینک تأیید ایمیل دوباره ارسال شد.');
    }
}
