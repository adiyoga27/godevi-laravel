<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\BlogTag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogTagController extends Controller
{
    public function index() { $tags = BlogTag::all(); return view('admin.blog.tags.index', compact('tags')); }
    public function create() { return view('admin.blog.tags.create'); }
    public function store(Request $request)
    {
        $validated = $request->validate(['name' => ['required', 'string', 'max:191'], 'slug' => ['nullable', 'string', 'unique:blog_tags,slug']]);
        $validated['slug'] = $validated['slug'] ?: Str::slug($validated['name']);
        BlogTag::create($validated);
        return redirect()->route('admin.blog.tags.index')->with('success', 'Tag created.');
    }
    public function edit(int $id) { return view('admin.blog.tags.edit', ['tag' => BlogTag::findOrFail($id)]); }
    public function update(Request $request, int $id)
    {
        $validated = $request->validate(['name' => ['required', 'string', 'max:191'], 'slug' => ['required', 'string', 'unique:blog_tags,slug,' . $id]]);
        BlogTag::findOrFail($id)->update($validated);
        return redirect()->route('admin.blog.tags.index')->with('success', 'Tag updated.');
    }
    public function destroy(int $id) { BlogTag::destroy($id); return response()->json(['success' => true]); }
}
