<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyProfileController extends Controller
{
    public function edit(): View
    {
        $profile = CompanyProfile::query()->first() ?? new CompanyProfile([
            'name' => config('company.name'),
            'tagline' => config('company.tagline'),
            'about' => config('company.about'),
            'vision' => config('company.vision', ''),
            'mission' => config('company.mission', ''),
            'email' => config('company.email'),
            'phone' => config('company.phone'),
            'address' => config('company.address'),
            'hours' => config('company.hours'),
            'founded' => config('company.founded'),
            'stats_clients' => config('company.stats.clients'),
            'stats_satisfaction' => config('company.stats.satisfaction'),
        ]);

        return view('admin.company.edit', compact('profile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tagline' => ['required', 'string', 'max:255'],
            'about' => ['required', 'string', 'max:5000'],
            'vision' => ['required', 'string', 'max:5000'],
            'mission' => ['required', 'string', 'max:5000'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:1000'],
            'hours' => ['required', 'string', 'max:255'],
            'founded' => ['required', 'integer', 'min:1900', 'max:'.now()->year],
            'stats_clients' => ['required', 'integer', 'min:0', 'max:10000000'],
            'stats_satisfaction' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $profile = CompanyProfile::query()->first() ?? new CompanyProfile;
        $profile->fill($validated)->save();

        return redirect()->route('admin.company.edit')->with('status', 'Profil perusahaan berhasil disimpan.');
    }
}
