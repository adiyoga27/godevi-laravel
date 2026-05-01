<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogCategoryController extends Controller
{
    public function index() { $categories = BlogCategory::all(); return view('admin.blog.categories.index', compact('categories')); }
    public function create() { return view('admin.blog.categories.create'); }
    public function store(Request $request)
    {
        $validated = $request->validate(['name' => ['required', 'string', 'max:191'], 'slug' => ['nullable', 'string', 'unique:blog_categories,slug'], 'color' => ['nullable', 'string', 'max:7'], 'description' => ['nullable', 'string']]);
        $validated['slug'] = $validated['slug'] ?: Str::slug($validated['name']);
        BlogCategory::create($validated);
        return redirect()->route('admin.blog.categories.index')->with('success', 'Category created.');
    }
    public function edit(int $id) { return view('admin.blog.categories.edit', ['category' => BlogCategory::findOrFail($id)]); }
    public function update(Request $request, int $id)
    {
        $validated = $request->validate(['name' => ['required', 'string', 'max:191'], 'slug' => ['required', 'string', 'unique:blog_categories,slug,' . $id], 'color' => ['nullable', 'string', 'max:7'], 'description' => ['nullable', 'string']]);
        BlogCategory::findOrFail($id)->update($validated);
        return redirect()->route('admin.blog.categories.index')->with('success', 'Category updated.');
    }
    public function destroy(int $id) { BlogCategory::destroy($id); return response()->json(['success' => true]); }
}
