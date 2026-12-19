<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Post;
use App\Models\Education;
use App\Models\Experience;

class PortfolioController extends Controller
{
    /**
     * Display the portfolio page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Fetch data from the database
        $skills = Skill::orderByRaw("CASE 
            WHEN category = 'Linguagens' THEN 1 
            WHEN category = 'Frameworks' THEN 2 
            WHEN category = 'Banco de Dados' THEN 3 
            WHEN category = 'DevOps' THEN 4 
            ELSE 5 END")
            ->orderBy('order', 'asc')
            ->get();
        $projects = Project::visible()->with('images')->orderBy('order', 'asc')->get();
        $posts = Post::whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();
        $educations = Education::orderBy('order', 'asc')->get();
        $experiences = Experience::orderBy('order', 'asc')->get();  


        return view('portfolio.index', compact(
            'skills',
            'projects',
            'posts',
            'educations',
            'experiences'
        ));
    }

    /**
     * Display the ebook landing page.
     *
     * @return \Illuminate\View\View
     */
    public function ebook()
    {
        // You might fetch ebook-specific data here later if needed
        return view('ebook');
    }
    /**
     * Display a single blog post.
     *
     * @param string $slug
     * @return \Illuminate\View\View
     */
    public function post($slug)
    {
        $post = Post::where('slug', $slug)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->firstOrFail();

        return view('portfolio.post', compact('post'));
    }

    /**
     * Display a single project page.
     *
     * @param string $slug
     * @return \Illuminate\View\View
     */
    public function project($slug)
    {
        $query = Project::with('images')
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug);
                if (ctype_digit((string) $slug)) {
                    $q->orWhere('id', (int) $slug);
                }
            });

        if (!auth()->check()) {
            $query->where('is_visible', true);
        }

        $project = $query->firstOrFail();

        return view('portfolio.project', compact('project'));
    }
}
