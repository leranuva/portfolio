<?php

namespace App\Http\Controllers;

use App\Helpers\MarkdownHelper;
use App\Models\BlogPost;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function show(string $slug): View
    {
        $post = BlogPost::published()->where('slug', $slug)->firstOrFail();

        $relatedPosts = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('blog.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
            'articleHtml' => MarkdownHelper::toHtml($post->content ?? ''),
            'articleDescription' => $post->excerpt ?: Str::limit(strip_tags($post->content ?? ''), 160),
        ]);
    }
}
