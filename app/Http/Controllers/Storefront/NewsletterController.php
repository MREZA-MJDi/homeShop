<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:190']]);
        NewsletterSubscriber::query()->updateOrCreate(
            ['email' => mb_strtolower($data['email'])],
            ['is_active' => true, 'subscribed_at' => now()],
        );
        return back()->with('success', 'عضویت در خبرنامه با موفقیت ثبت شد.');
    }
}
