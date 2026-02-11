<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\UserDataTable;
use App\DataTables\UsersUnderReviewDataTable;
use App\Models\GeneralNote;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Users\StoreUserRequest;
use App\Http\Requests\Admin\Users\UpdateUserRequest;
use App\Models\User;
use App\Services\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class UserController extends Controller
{
    public function index(UserDataTable $dataTable)
    {
        $this->authorize('viewAny', User::class);

        return $dataTable->render('admin.users.index');
    }

    public function store(StoreUserRequest $request)
    {
        $this->authorize('create', User::class);

        User::create([
            'active'        => 1 ,
            'account_type'  => 'client',
            'name'          => $request->name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'password'      => bcrypt($request->password),
            'image'         => $request->image,
        ]);

        return back()->with('success', __('The action ran successfully!'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $this->authorize('update', User::class);

        $user->update([
            'name'  => $request->edit_name,
            'email' => $request->edit_email,
            'phone' => $request->edit_phone,
            'active'=> $request->edit_active,
        ]);

        if($request->edit_password) {
            $user->update([ 'password' => bcrypt($request->edit_password) ]);
        }

        if ($request->hasFile('edit_image')) {
            $user->update([ 'image' => $request->edit_image ]);

            if(!empty($user->image)) {
                Storage::delete($user->image);
            }
        }

        return back()->with('success', __('The action ran successfully!'));
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', User::class);

//        if($user->advertisements()->count()) {
//            return back()->with('error', 'User cannot be deleted due to his Added ads');
//        }

        $user->delete();
        $user->advertisements()->delete();
        return back()->with('success', __('The action ran successfully!'));
    }

    public function addNotes($userId, Request $request)
    {
        if($request->note) {
            GeneralNote::create([
                'admin_id'      => auth()->id(),
                'type'          => 'user',
                'type_id'       => $userId,
                'note'          => $request->note
            ]);
        }

        return back()->with('success', __('The action ran successfully!'));
    }

    public function changeStatus($userId)
    {
        $user = User::find($userId);

        $status = $user->active == 1 ? 2 : 1;

        $user->update([ 'active' => $status ]);
        Notification::notify('deactivate', $userId, $userId, null,
            __('Myzzone'), $status==2?__('Your account is deactivated by Admin'):__('Your account is activated by Admin'));


        return response()->json($status);
    }

    public function changeFollowUp($userId)
    {
        $user = User::find($userId);

        $followUp = $user->follow_up == 1 ? 0 : 1;

        $user->update([ 'follow_up' => $followUp ]);

        return response()->json($followUp);
    }

    public function sendNotification($userId)
    {
        if($userId) {
            Notification::notify('admin', $userId, null, null,
                __('Myzzone'), request()->text);
        }

        return back()->with('success', __('The action ran successfully!'));
    }

    public function underRevision(UsersUnderReviewDataTable $dataTable)
    {
        return $dataTable->render('admin.users.under_revision');
    }
    
    public function verifications(UserDataTable $dataTable)
    {
        $this->authorize('viewAny', User::class);
        return $dataTable->with(['show_verifications' => true])->render('admin.users.verifications');
    }

    public function verify($userId, Request $request)
    {
        $this->authorize('update', User::class);

        $request->validate([
            'verified_from' => 'required|date|after_or_equal:today',
            'verified_to' => 'required|date|after:verified_from',
            'verified_views_limit' => 'required|integer|min:1',
        ]);

        $user = User::findOrFail($userId);

        $user->update([
            'is_verified' => true,
            'verified_from' => $request->verified_from,
            'verified_to' => $request->verified_to,
            'verified_views_limit' => $request->verified_views_limit,
            'verified_views_remaining' => $request->verified_views_limit,
            'verification_request_status' => $user->verification_request_status ? 'approved' : null,
        ]);

        $verifiedFrom = Carbon::parse($request->verified_from)->format('Y-m-d');
        $verifiedTo = Carbon::parse($request->verified_to)->format('Y-m-d');

        $title = __('Account verified');
        $body = __('Your account has been verified from :from to :to with a view limit of :views.', [
            'from' => $verifiedFrom,
            'to' => $verifiedTo,
            'views' => number_format($request->verified_views_limit),
        ]);

        Notification::notify('admin-verify', $userId, auth()->id(), null, $title, $body);

        return back()->with('success', __('The action ran successfully!'));
    }
}
