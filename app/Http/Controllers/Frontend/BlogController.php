<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Services\SeoService;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request, SeoService $seo)
    {
        $seo->set('Blog', 'Travel tips, cultural insights, and stories from Bali villages.');

        $query = BlogPost::published()->with(['author', 'category', 'tags']);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('excerpt', 'like', '%' . $request->search . '%');
        }

        $featured = BlogPost::published()->with('author')->latest('published_at')->first();
        $posts = $query->latest('published_at')->paginate(9);
        $categories = BlogCategory::has('posts')->get();
        $recentPosts = BlogPost::published()->latest('published_at')->take(5)->get();
        $allTags = BlogTag::has('posts')->get();

        return view('frontend.blog.index', compact('featured', 'posts', 'categories', 'recentPosts', 'allTags'));
    }

    public function show(string $slug, SeoService $seo)
    {
        $post = BlogPost::published()->where('slug', $slug)
            ->with(['author', 'category', 'tags', 'comments' => fn($q) => $q->where('is_approved', true)->whereNull('parent_id')])
            ->firstOrFail();

        $post->increment('views');

        $seo->set($post->title, $post->meta_description ?? $post->excerpt ?? strip_tags($post->content), $post->featured_image, 'article');

        $related = BlogPost::published()->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)->take(3)->get();

        return view('frontend.blog.show', compact('post', 'related'));
    }

    public function category(string $slug, SeoService $seo)
    {
        $category = BlogCategory::where('slug', $slug)->firstOrFail();
        $seo->set($category->name, 'Blog posts about ' . $category->name);
        $posts = BlogPost::published()->where('category_id', $category->id)->latest('published_at')->paginate(9);
        return view('frontend.blog.category', compact('category', 'posts'));
    }

    public function tag(string $slug, SeoService $seo)
    {
        $tag = BlogTag::where('slug', $slug)->firstOrFail();
        $seo->set('Tag: ' . $tag->name, 'Blog posts tagged with ' . $tag->name);
        $posts = BlogPost::published()->whereHas('tags', fn($q) => $q->where('blog_tags.slug', $slug))->latest('published_at')->paginate(9);
        return view('frontend.blog.tag', compact('tag', 'posts'));
    }

    public function like(Request $request, int $id)
    {
        $request->validate(['post_id' => 'required|exists:blog_posts,id']);
        $userId = auth()->id();
        $exists = \App\Models\BlogPostLike::where('post_id', $id)->where('user_id', $userId)->exists();
        if ($exists) {
            \App\Models\BlogPostLike::where('post_id', $id)->where('user_id', $userId)->delete();
            return response()->json(['liked' => false]);
        }
        \App\Models\BlogPostLike::create(['post_id' => $id, 'user_id' => $userId]);
        return response()->json(['liked' => true]);
    }
}
