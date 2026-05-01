<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OurTeam;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BoardExpertController extends Controller
{
    public function index()
    {
        return view('admin.board-expert.index');
    }

    public function getData(Request $request)
    {
        $query = OurTeam::select(['id', 'name', 'position', 'photo', 'sort_order', 'is_active', 'created_at']);

        return DataTables::of($query)
            ->addColumn('photo', fn($row) => $row->photo
                ? '<img src="' . asset('storage/' . $row->photo) . '" width="50" height="50" style="object-fit:cover;border-radius:50%">'
                : '<span class="text-muted">No photo</span>')
            ->editColumn('is_active', fn($row) => $row->is_active
                ? '<span class="badge badge-success">Active</span>'
                : '<span class="badge badge-secondary">Inactive</span>')
            ->addColumn('action', fn($row) => view('admin.board-expert._actions', ['row' => $row])->render())
            ->rawColumns(['photo', 'is_active', 'action'])
            ->make(true);
    }

    public function create()
    {
        return view('admin.board-expert.create');
    }

    public function store(Request $request, ImageService $imageService)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'linkedin' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('photo')) {
            $uploaded = $imageService->upload($request->file('photo'), 'board-expert');
            $data['photo'] = $uploaded['original'];
        }

        OurTeam::create($data);

        return redirect()->route('admin.board-expert.index')->with('success', 'Board expert created successfully.');
    }

    public function edit(int $id)
    {
        $member = OurTeam::findOrFail($id);
        return view('admin.board-expert.edit', compact('member'));
    }

    public function update(Request $request, int $id, ImageService $imageService)
    {
        $member = OurTeam::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'linkedin' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('photo')) {
            $uploaded = $imageService->upload($request->file('photo'), 'board-expert', $member->photo);
            $data['photo'] = $uploaded['original'];
        }

        $member->update($data);
        return redirect()->route('admin.board-expert.index')->with('success', 'Board expert updated successfully.');
    }

    public function destroy(int $id)
    {
        OurTeam::destroy($id);
        return response()->json(['success' => true]);
    }
}
