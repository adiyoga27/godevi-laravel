<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBlogPostRequest;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Models\VillageDetail;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class BlogController extends Controller
{
    public function index() { return view('admin.blog.index'); }

    public function getData(Request $request)
    {
        if (!auth()->user()->hasRole('admin')) {
            $villageId = auth()->user()->villageDetail?->id;
            $query = BlogPost::with(['author', 'category'])->where('village_id', $villageId)
                ->select(['id', 'title', 'slug', 'author_id', 'category_id', 'status', 'published_at', 'views', 'created_at']);
        } else {
            $query = BlogPost::with(['author', 'category'])
                ->select(['id', 'title', 'slug', 'author_id', 'category_id', 'status', 'published_at', 'views', 'created_at']);
        }

        return DataTables::of($query)
            ->addColumn('author', fn($r) => $r->author?->name)
            ->addColumn('category', fn($r) => $r->category?->name)
            ->editColumn('status', fn($r) => view('admin.blog._status', ['status' => $r->status])->render())
            ->addColumn('action', fn($r) => view('admin.blog._actions', ['row' => $r])->render())
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

    public function create() { return view('admin.blog.create', ['categories' => BlogCategory::all(), 'tags' => BlogTag::all(), 'villages' => VillageDetail::active()->get()]); }

    public function store(StoreBlogPostRequest $request, ImageService $imageService)
    {
        $data = $request->validated();
        $data['author_id'] = auth()->id();
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        if ($data['status'] === 'published' && !$data['published_at']) $data['published_at'] = now();
        if ($request->hasFile('featured_image')) { $data['featured_image'] = $imageService->upload($request->file('featured_image'), 'blog')['original']; }

        $post = BlogPost::create($data);
        if ($request->tags) $post->tags()->sync($request->tags);

        return redirect()->route('admin.blog.index')->with('success', 'Post created.');
    }

    public function edit(int $id) { return view('admin.blog.edit', ['post' => BlogPost::with('tags')->findOrFail($id), 'categories' => BlogCategory::all(), 'tags' => BlogTag::all(), 'villages' => VillageDetail::active()->get()]); }

    public function update(StoreBlogPostRequest $request, int $id, ImageService $imageService)
    {
        $post = BlogPost::findOrFail($id);
        $data = $request->validated();
        if ($data['status'] === 'published' && !$data['published_at']) $data['published_at'] = now();
        if ($request->hasFile('featured_image')) { $data['featured_image'] = $imageService->upload($request->file('featured_image'), 'blog', $post->featured_image)['original']; }
        $post->update($data);
        $post->tags()->sync($request->tags ?? []);
        return redirect()->route('admin.blog.index')->with('success', 'Post updated.');
    }

    public function destroy(int $id) { BlogPost::destroy($id); return response()->json(['success' => true]); }
}
