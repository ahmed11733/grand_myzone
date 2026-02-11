<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Notifications\StoreNotificationRequest;
use App\Models\User;
use App\Services\Notification;
use App\Services\NotifyFor;

class NotificationController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', \App\Models\Notification::class);

        $users =
        User::where('account_type', 'client')
        ->select('id', 'name')
        ->whereNotNull('name')
        ->get();

        return view('admin.notifications.index', compact('users'));
    }

    public function store(StoreNotificationRequest $request)
    {
        $this->authorize('create', \App\Models\Notification::class);

        if ($request->notify_type == 'all') {
            \App\Models\Notification::create([
                'type'  => 'admin',
                'text'  => $request->text,
                'is_all'=> 1
            ]);

            NotifyFor::send('users', [
                'type'  => 'admin',
                'title' => __('Myzzone'),
                'body'  => $request->text,
                'sound' => 'default',
            ]);
        }
        else {
            foreach ($request->notify_users as $notify_user) {
                Notification::notify('admin', $notify_user, null, null,
                    __('Myzzone'), $request->text);
            }
        }

        return back()->with('success', __('The action ran successfully!'));
    }

    public function destroy($id)
    {
        $this->authorize('delete', \App\Models\Notification::class);

        \App\Models\Notification::find($id)->delete();

        return back()->with('success', __('The action ran successfully!'));
    }
}
