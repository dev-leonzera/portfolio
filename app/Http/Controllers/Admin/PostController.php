<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Stevebauman\Purify\Facades\Purify;

use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::orderBy('created_at', 'desc')->get();
        return view('admin.post.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.post.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'content' => 'required|string',
            'content_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'published_at' => 'nullable|date',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        // Sanitiza o conteúdo do post
        $validated['content'] = Purify::clean($validated['content']);
        if (isset($validated['content_en'])) {
            $validated['content_en'] = Purify::clean($validated['content_en']);
        }
        
        // Gera slug único
        $baseSlug = Str::slug($validated['title']) ?: 'post-' . time();
        $slug = $baseSlug;
        $counter = 1;
        while (Post::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }
        $validated['slug'] = $slug;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
            $validated['image'] = $path;
        }

        if (isset($validated['published_at'])) {
            $validated['published_at'] = \Illuminate\Support\Carbon::parse($validated['published_at'])->format('Y-m-d H:i:s');
        }

        Post::create($validated);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('admin.post.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $categories = Category::all();
        return view('admin.post.edit', compact('post', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'content' => 'required|string',
            'content_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'published_at' => 'nullable|date',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        // Sanitiza o conteúdo do post
        $validated['content'] = Purify::clean($validated['content']);
        if (isset($validated['content_en'])) {
            $validated['content_en'] = Purify::clean($validated['content_en']);
        }
        
        // Atualiza o slug se o título mudou garantindo unicidade
        if ($post->title !== $validated['title']) {
            $baseSlug = Str::slug($validated['title']) ?: 'post-' . $post->id;
            $slug = $baseSlug;
            $counter = 1;
            while (Post::where('slug', $slug)->where('id', '!=', $post->id)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }
            $validated['slug'] = $slug;
        }

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $path = $request->file('image')->store('posts', 'public');
            $validated['image'] = $path;
        }

        if (isset($validated['published_at'])) {
            $validated['published_at'] = \Illuminate\Support\Carbon::parse($validated['published_at'])->format('Y-m-d H:i:s');
        }

        $post->update($validated);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post excluído com sucesso!');
    }

    /**
     * Handle image upload from WYSIWYG editor.
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $path = $request->file('file')->store('editor', 'public');
        return response()->json(['location' => asset('storage/' . $path)]);
    }
}