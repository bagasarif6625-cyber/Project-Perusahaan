<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.services.index', ['services' => Service::orderBy('sort')->paginate(10)]);
    }

    public function create(): View
    {
        return view('admin.services.form', ['service' => new Service]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['features'] = $this->features($validated['features'] ?? '');
        Service::create($validated);

        return redirect()->route('admin.services.index')->with('status', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['features'] = $this->features($validated['features'] ?? '');
        $service->update($validated);

        return redirect()->route('admin.services.index')->with('status', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return back()->with('status', 'Layanan berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'icon' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:5000'],
            'features' => ['nullable', 'string', 'max:3000'],
            'sort' => ['required', 'integer', 'min:0', 'max:65535'],
        ];
    }

    /** @return list<string> */
    private function features(string $features): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $features) ?: [])));
    }
}
