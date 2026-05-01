<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePackageRequest;
use App\Models\CategoryPackage;
use App\Models\Package;
use App\Models\VillageDetail;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class PackageController extends Controller
{
    public function index() { return view('admin.packages.index'); }

    public function getData(Request $request)
    {
        if (!auth()->user()->hasRole('admin')) {
            $villageId = auth()->user()->villageDetail?->id;
            $query = Package::with(['category', 'village'])->where('village_id', $villageId)
                ->select(['id', 'name', 'slug', 'category_id', 'village_id', 'price', 'duration', 'is_active', 'created_at']);
        } else {
            $query = Package::with(['category', 'village'])
                ->select(['id', 'name', 'slug', 'category_id', 'village_id', 'price', 'duration', 'is_active', 'created_at']);
        }

        return DataTables::of($query)
            ->addColumn('category', fn($r) => $r->category?->name)
            ->addColumn('village', fn($r) => $r->village?->village_name)
            ->editColumn('is_active', fn($r) => $r->is_active
                ? '<span class="badge badge-success">Active</span>'
                : '<span class="badge badge-secondary">Inactive</span>')
            ->editColumn('price', fn($r) => number_format($r->price, 0, ',', '.'))
            ->addColumn('action', fn($r) => view('admin.packages._actions', ['row' => $r])->render())
            ->rawColumns(['is_active', 'action'])
            ->make(true);
    }

    public function create() { return view('admin.packages.create', ['categories' => CategoryPackage::where('is_active', true)->get(), 'villages' => VillageDetail::active()->get()]); }
    public function store(StorePackageRequest $request, ImageService $imageService) { $data = $request->validated(); $data['slug'] = $data['slug'] ?: Str::slug($data['name']); $data['created_by'] = auth()->id(); if ($request->hasFile('default_img')) { $data['default_img'] = $imageService->upload($request->file('default_img'), 'packages')['original']; } Package::create($data); return redirect()->route('admin.packages.index')->with('success', 'Package created.'); }
    public function edit(int $id) { return view('admin.packages.edit', ['package' => Package::findOrFail($id), 'categories' => CategoryPackage::where('is_active', true)->get(), 'villages' => VillageDetail::active()->get()]); }
    public function update(StorePackageRequest $request, int $id, ImageService $imageService) { $p = Package::findOrFail($id); $data = $request->validated(); if ($request->hasFile('default_img')) { $data['default_img'] = $imageService->upload($request->file('default_img'), 'packages', $p->default_img)['original']; } $p->update($data); return redirect()->route('admin.packages.index')->with('success', 'Package updated.'); }
    public function destroy(int $id) { Package::destroy($id); return response()->json(['success' => true]); }
    public function toggle(int $id) { $p = Package::findOrFail($id); $p->is_active = !$p->is_active; $p->save(); return response()->json(['success' => true, 'is_active' => $p->is_active]); }
}
