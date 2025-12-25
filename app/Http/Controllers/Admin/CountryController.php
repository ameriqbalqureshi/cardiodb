<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index()
    {
        $countries = Country::orderBy('name')->paginate(50);
        return view('admin.countries.index', compact('countries'));
    }

    public function create()
    {
        return view('admin.countries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:countries,name',
            'code' => 'required|string|max:3|unique:countries,code',
            'iso2' => 'required|string|max:2|unique:countries,iso2',
            'phone_code' => 'nullable|string|max:10',
            'is_active' => 'boolean',
        ]);

        Country::create($validated);

        return redirect()->route('admin.countries.index')->with('status', 'country-created');
    }

    public function edit(Country $country)
    {
        return view('admin.countries.edit', compact('country'));
    }

    public function update(Request $request, Country $country)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:countries,name,' . $country->id,
            'code' => 'required|string|max:3|unique:countries,code,' . $country->id,
            'iso2' => 'required|string|max:2|unique:countries,iso2,' . $country->id,
            'phone_code' => 'nullable|string|max:10',
            'is_active' => 'boolean',
        ]);

        $country->update($validated);

        return redirect()->route('admin.countries.index')->with('status', 'country-updated');
    }

    public function destroy(Country $country)
    {
        // Check if country has associated profiles
        if ($country->profiles()->count() > 0) {
            return redirect()->route('admin.countries.index')
                ->with('error', 'Cannot delete country with associated profiles');
        }

        $country->delete();

        return redirect()->route('admin.countries.index')->with('status', 'country-deleted');
    }

    public function toggleActive(Country $country)
    {
        $country->update(['is_active' => !$country->is_active]);

        return redirect()->route('admin.countries.index')->with('status', 'country-status-updated');
    }
}
