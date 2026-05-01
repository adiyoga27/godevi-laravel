<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\VillageDetail;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class VillageController extends Controller
{
    public function index() { return view('admin.villages.index'); }

    public function getData()
    {
        $query = VillageDetail::with('user')->select(['id', 'user_id', 'village_name', 'slug', 'contact_person', 'is_active', 'created_at']);
        return DataTables::of($query)
            ->addColumn('owner', fn($r) => $r->user?->name)
            ->editColumn('is_active', fn($r) => $r->is_active ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-secondary">Inactive</span>')
            ->addColumn('action', fn($r) => view('admin.villages._actions', ['row' => $r])->render())
            ->rawColumns(['is_active', 'action'])
            ->make(true);
    }

    public function edit(int $id) { return view('admin.villages.edit', ['village' => VillageDetail::findOrFail($id)]); }

    public function update(Request $request, int $id)
    {
        $village = VillageDetail::findOrFail($id);
        $validated = $request->validate([
            'village_name' => ['required', 'string', 'max:191'],
            'slug' => ['required', 'string', 'unique:village_details,slug,' . $id],
            'description' => ['nullable', 'string'],
            'village_address' => ['nullable', 'string'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
            'contact_person' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:191'],
            'meta_description' => ['nullable', 'string', 'max:160'],
            'is_active' => ['boolean'],
        ]);
        $village->update($validated);
        return redirect()->route('admin.villages.index')->with('success', 'Village updated.');
    }
}
