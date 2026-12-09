<?php

namespace App\Http\Controllers;

use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('notifications', [
            'items' => Notification::where('user_id', $user->id)->latest('id')->get(),
            'unread' => Notification::where('user_id', $user->id)->unread()->count(),
        ]);
    }

    public function readAll()
    {
        Notification::where('user_id', auth()->id())->unread()->update(['read_at' => now()]);

        return back()->with('status', 'تم تعليم كل التنبيهات كمقروءة.');
    }
}
