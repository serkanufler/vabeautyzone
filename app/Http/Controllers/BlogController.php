<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\MenuLink;
use App\Models\SiteSetting;

class BlogController extends Controller
{
    public function index()
    {
        return view('blog.index', [
            'menuLinks' => MenuLink::where('is_active', true)->where('location', 'nav')->orderBy('sort_order')->get(),
            'site' => SiteSetting::first(),
            'posts' => BlogPost::where('is_active', true)->orderBy('published_at', 'desc')->paginate(6),
        ]);
    }

    public function show(string $slug)
    {
        $post = BlogPost::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('blog.show', [
            'menuLinks' => MenuLink::where('is_active', true)->where('location', 'nav')->orderBy('sort_order')->get(),
            'site' => SiteSetting::first(),
            'post' => $post,
        ]);
    }
}
