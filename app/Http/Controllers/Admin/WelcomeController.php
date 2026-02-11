<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Welcomes\UpdateWelcomeRequest;
use App\Models\Welcome;

class WelcomeController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Welcome::class);


        return view('admin.welcomes.index');
    }

    public function update(UpdateWelcomeRequest $request, Welcome $welcome)
    {
        $this->authorize('update', Welcome::class);

        $welcome->update([
            'title'     => $request->edit_title_ar,
            'content'   => $request->edit_content_ar,
            'image'     => $request->edit_image,
            'language'  => 'ar'
        ]);

        $welcome->translation()->update([
            'title'     => $request->edit_title_en,
            'content'   => $request->edit_content_en,
            'language'  => 'en'
        ]);

        return back()->with('success', __('The action ran successfully!'));
    }
}
