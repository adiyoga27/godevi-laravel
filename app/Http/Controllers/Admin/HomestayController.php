<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreHomestayRequest;
use App\Models\CategoryHomestay;
use App\Models\Homestay;
use App\Models\VillageDetail;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class HomestayController extends Controller
{
    public function index() { return view('admin.homestay.index'); }

    public function getData(Request $request)
    {
        if (!auth()->user()->hasRole('admin')) {
            $villageId = auth()->user()->villageDetail?->id;
            $query = Homestay::with(['category', 'village'])->where('village_id', $villageId)
                ->select(['id', 'name', 'slug', 'category_id', 'village_id', 'price_per_night', 'owner_name', 'is_active', 'created_at']);
        } else {
            $query = Homestay::with(['category', 'village'])
                ->select(['id', 'name', 'slug', 'category_id', 'village_id', 'price_per_night', 'owner_name', 'is_active', 'created_at']);
        }

        return DataTables::of($query)
            ->addColumn('category', fn($r) => $r->category?->name)
            ->addColumn('village', fn($r) => $r->village?->village_name)
            ->editColumn('is_active', fn($r) => $r->is_active
                ? '<span class="badge badge-success">Active</span>'
                : '<span class="badge badge-secondary">Inactive</span>')
            ->editColumn('price_per_night', fn($r) => number_format($r->price_per_night, 0, ',', '.'))
            ->addColumn('action', fn($r) => view('admin.homestay._actions', ['row' => $r])->render())
            ->rawColumns(['is_active', 'action'])
            ->make(true);
    }

    public function create()
    {
        return view('admin.homestay.create', [
            'categories' => CategoryHomestay::where('is_active', true)->get(),
            'villages' => VillageDetail::active()->get(),
        ]);
    }

    public function store(StoreHomestayRequest $request, ImageService $imageService)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        if ($request->hasFile('default_img')) {
            $data['default_img'] = $imageService->upload($request->file('default_img'), 'homestay')['original'];
        }
        Homestay::create($data);
        return redirect()->route('admin.homestays.index')->with('success', 'Homestay created.');
    }

    public function edit(int $id)
    {
        return view('admin.homestay.edit', [
            'homestay' => Homestay::findOrFail($id),
            'categories' => CategoryHomestay::where('is_active', true)->get(),
            'villages' => VillageDetail::active()->get(),
        ]);
    }

    public function update(StoreHomestayRequest $request, int $id, ImageService $imageService)
    {
        $homestay = Homestay::findOrFail($id);
        $data = $request->validated();
        if ($request->hasFile('default_img')) {
            $data['default_img'] = $imageService->upload($request->file('default_img'), 'homestay', $homestay->default_img)['original'];
        }
        $homestay->update($data);
        return redirect()->route('admin.homestays.index')->with('success', 'Homestay updated.');
    }

    public function destroy(int $id) { Homestay::destroy($id); return response()->json(['success' => true]); }
    public function toggle(int $id) { $h = Homestay::findOrFail($id); $h->is_active = !$h->is_active; $h->save(); return response()->json(['success' => true, 'is_active' => $h->is_active]); }
}
