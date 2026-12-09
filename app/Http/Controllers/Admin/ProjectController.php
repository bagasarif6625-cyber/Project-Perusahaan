<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('admin.projects.index', ['projects' => Project::latest('year')->latest('id')->paginate(10)]);
    }

    public function report(): View
    {
        return view('admin.projects.report', ['projects' => Project::orderByDesc('year')->orderBy('title')->get()]);
    }

    public function downloadReport(): Response
    {
        return Pdf::loadView('admin.projects.pdf', [
            'projects' => Project::orderByDesc('year')->orderBy('title')->get(),
        ])->setPaper('a4', 'landscape')->download('laporan-portofolio.pdf');
    }

    public function create(): View
    {
        return view('admin.projects.form', ['project' => new Project]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('projects', 'public');
        }

        unset($validated['image']);
        Project::create($validated);

        return redirect()->route('admin.projects.index')->with('status', 'Portofolio berhasil ditambahkan.');
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.form', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            if ($project->image_path) {
                Storage::disk('public')->delete($project->image_path);
            }

            $validated['image_path'] = $request->file('image')->store('projects', 'public');
        }

        unset($validated['image']);
        $project->update($validated);

        return redirect()->route('admin.projects.index')->with('status', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        if ($project->image_path) {
            Storage::disk('public')->delete($project->image_path);
        }

        $project->delete();

        return back()->with('status', 'Portofolio berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'client' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:2000', 'max:'.(now()->year + 1)],
            'description' => ['required', 'string', 'max:5000'],
            'color_from' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'color_to' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}
