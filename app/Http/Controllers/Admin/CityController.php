<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Cities\StoreCityRequest;
use App\Http\Requests\Admin\Cities\UpdateCityRequest;
use App\Models\City;
use App\Models\Government;

class CityController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', City::class);

        $governments = Government::whereNull('translation_id')->get();

        return view('admin.locations.cities.index', compact('governments'));
    }

    public function store(StoreCityRequest $request)
    {
        $this->authorize('create', City::class);

        $city = City::create([
            'name'          => $request->name_ar,
            'government_id' => $request->government_id,
            'language'  => 'ar',
        ]);

        $city->translation()->create([
            'name'      => $request->name_en,
            'language'  => 'en',

        ]);

        return back()->with('success', __('The action ran successfully!'));
    }

    public function update(UpdateCityRequest $request, City $city)
    {
        $this->authorize('update', City::class);

        $city->update([
            'name'          => $request->edit_name_ar,
            'government_id' => $request->edit_government_id,
        ]);

        $city->translation()->update([
            'name'      => $request->edit_name_en,
            'language'  => 'en',

        ]);

        return back()->with('success', __('The action ran successfully!'));
    }

    public function destroy($id)
    {
        $this->authorize('delete', City::class);

        $city = City::findOrFail($id);

        $city->translation()->delete();

        $city->delete();

        return back()->with('success', __('The action ran successfully!'));
    }
}
