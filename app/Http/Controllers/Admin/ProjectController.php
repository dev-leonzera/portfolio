<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Services\GitHubService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(GitHubService $gitHubService)
    {
        $projects = Project::withCount('images')
            ->orderBy('is_visible', 'desc')
            ->orderBy('order', 'asc')
            ->orderBy('updated_at', 'desc')
            ->get();

        $stats = [
            'total' => $projects->count(),
            'visible' => $projects->where('is_visible', true)->count(),
            'hidden' => $projects->where('is_visible', false)->count(),
            'github_username' => $gitHubService->getUsername(),
        ];

        return view('admin.project.index', compact('projects', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.project.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255|unique:projects,slug',
            'description' => 'required|string',
            'description_en' => 'nullable|string',
            'content' => 'nullable|string',
            'content_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'photos' => 'nullable|array',
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'project_link' => 'nullable|url:http,https|max:2048',
            'github_link' => 'nullable|url:http,https|max:2048',
            'technologies' => 'required',
            'order' => 'required|integer|min:0',
            'is_visible' => 'nullable',
        ]);

        $validated['is_visible'] = $request->boolean('is_visible', true);

        if (is_string($validated['technologies'])) {
            $validated['technologies'] = array_values(array_filter(array_map('trim', explode(',', $validated['technologies']))));
        }

        // Trata o slug garantindo base válida antes do loop de unicidade
        $baseSlug = ($request->filled('slug') ? Str::slug($request->slug) : Str::slug($request->title)) ?: 'projeto-' . time();
        $slug = $baseSlug;
        $counter = 1;
        while (Project::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }
        $validated['slug'] = $slug;

        // Upload da imagem de capa/thumbnail
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('projects', 'public');
        }

        $project = Project::create($validated);

        // Upload das fotos da galeria
        if ($request->hasFile('photos')) {
            $order = 0;
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('projects/gallery', 'public');
                $project->images()->create([
                    'image_path' => $path,
                    'order' => $order++,
                ]);
            }
        }

        return redirect()->route('admin.projects.index')
            ->with('success', 'Projeto criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $project->load('images');
        return view('admin.project.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        $project->load('images');
        return view('admin.project.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255|unique:projects,slug,' . $project->id,
            'description' => 'required|string',
            'description_en' => 'nullable|string',
            'content' => 'nullable|string',
            'content_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'photos' => 'nullable|array',
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'project_link' => 'nullable|url:http,https|max:2048',
            'github_link' => 'nullable|url:http,https|max:2048',
            'technologies' => 'required',
            'order' => 'required|integer|min:0',
            'is_visible' => 'nullable',
        ]);

        $validated['is_visible'] = $request->boolean('is_visible');

        if (is_string($validated['technologies'])) {
            $validated['technologies'] = array_values(array_filter(array_map('trim', explode(',', $validated['technologies']))));
        }

        // Trata o slug
        if ($request->filled('slug')) {
            $baseSlug = Str::slug($request->slug);
        } elseif (empty($project->slug)) {
            $baseSlug = Str::slug($request->title);
        } else {
            $baseSlug = $project->slug;
        }

        $baseSlug = $baseSlug ?: 'projeto-' . $project->id;
        $slug = $baseSlug;
        $counter = 1;
        while (Project::where('slug', $slug)->where('id', '!=', $project->id)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }
        $validated['slug'] = $slug;

        // Atualização da imagem principal
        if ($request->hasFile('image')) {
            if ($project->image) {
                Storage::disk('public')->delete($project->image);
            }
            $validated['image'] = $request->file('image')->store('projects', 'public');
        }

        $project->update($validated);

        // Upload de novas fotos para a galeria
        if ($request->hasFile('photos')) {
            $maxOrder = $project->images()->max('order') ?? -1;
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('projects/gallery', 'public');
                $project->images()->create([
                    'image_path' => $path,
                    'order' => ++$maxOrder,
                ]);
            }
        }

        return redirect()->route('admin.projects.index')
            ->with('success', 'Projeto atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        // Remove a capa principal
        if ($project->image) {
            Storage::disk('public')->delete($project->image);
        }

        // Remove todas as fotos da galeria do disco
        foreach ($project->images as $photo) {
            if ($photo->image_path) {
                Storage::disk('public')->delete($photo->image_path);
            }
        }

        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Projeto excluído com sucesso!');
    }

    /**
     * Remove a single gallery image.
     */
    public function destroyImage(ProjectImage $image)
    {
        if ($image->image_path) {
            Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Foto removida com sucesso!']);
        }

        return redirect()->back()->with('success', 'Foto removida da galeria com sucesso!');
    }

    /**
     * Sincroniza repositórios com a API do GitHub.
     */
    public function sync(GitHubService $gitHubService)
    {
        try {
            $result = $gitHubService->syncRepositories();

            return redirect()->route('admin.projects.index')
                ->with('success', $result['message']);
        } catch (\Exception $e) {
            return redirect()->route('admin.projects.index')
                ->with('error', 'Falha ao sincronizar com o GitHub: ' . $e->getMessage());
        }
    }

    /**
     * Alterna a visibilidade do projeto no portfólio.
     */
    public function toggleVisibility(Request $request, Project $project)
    {
        $project->is_visible = !$project->is_visible;
        $project->save();

        $message = $project->is_visible 
            ? "O projeto '{$project->title}' agora está visível no portfólio!"
            : "O projeto '{$project->title}' foi ocultado do portfólio.";

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'is_visible' => $project->is_visible,
                'message' => $message,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }
}