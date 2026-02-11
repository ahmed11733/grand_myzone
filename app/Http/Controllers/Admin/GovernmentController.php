<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Governments\StoreGovernmentsRequest;
use App\Http\Requests\Admin\Governments\UpdateGovernmentsRequest;
use App\Models\Government;

class GovernmentController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Government::class);

        return view('admin.locations.governments.index');
    }

    public function store(StoreGovernmentsRequest $request)
    {
        $this->authorize('create', Government::class);

        $government = Government::create([
            'name'      => $request->name_ar,
            'language'  => 'ar',
        ]);

        $government->translation()->create([
            'name'      => $request->name_en,
            'language'  => 'en',

        ]);

        return back()->with('success', __('The action ran successfully!'));
    }

    public function update(UpdateGovernmentsRequest $request, Government $government)
    {
        $this->authorize('update', Government::class);

        $government->update([
            'name' => $request->edit_name_ar,
        ]);

        $government->translation()->update([
            'name'      => $request->edit_name_en,
            'language'  => 'en',
       ]);

        return back()->with('success', __('The action ran successfully!'));
    }

    public function destroy($id)
    {
        $this->authorize('delete', Government::class);

        $government = Government::with('cities')->findOrFail($id);

        foreach ($government->cities as $city) {

            $city->areas()->delete();

            $city->delete();
        }

        $government->translation()->delete();

        $government->delete();

        return back()->with('success', __('The action ran successfully!'));
    }
}
