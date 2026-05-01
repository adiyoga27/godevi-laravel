<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEventRequest;
use App\Models\CategoryEvent;
use App\Models\Event;
use App\Models\VillageDetail;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class EventController extends Controller
{
    public function index()
    {
        return view('admin.events.index');
    }

    public function getData(Request $request)
    {
        if (!auth()->user()->hasRole('admin')) {
            $villageId = auth()->user()->villageDetail?->id;
            $query = Event::with(['category', 'village'])
                ->where('village_id', $villageId)
                ->select(['id', 'name', 'slug', 'category_id', 'village_id', 'date_event', 'price', 'is_active', 'created_at']);
        } else {
            $query = Event::with(['category', 'village'])
                ->select(['id', 'name', 'slug', 'category_id', 'village_id', 'date_event', 'price', 'is_active', 'created_at']);
        }

        return DataTables::of($query)
            ->addColumn('category', fn($row) => $row->category?->name)
            ->addColumn('village', fn($row) => $row->village?->village_name)
            ->editColumn('is_active', fn($row) => $row->is_active
                ? '<span class="badge badge-success">Active</span>'
                : '<span class="badge badge-secondary">Inactive</span>')
            ->editColumn('price', fn($row) => number_format($row->price, 0, ',', '.'))
            ->addColumn('action', fn($row) => view('admin.events._actions', ['row' => $row])->render())
            ->rawColumns(['is_active', 'action'])
            ->make(true);
    }

    public function create()
    {
        $categories = CategoryEvent::where('is_active', true)->get();
        $villages = VillageDetail::active()->get();
        return view('admin.events.create', compact('categories', 'villages'));
    }

    public function store(StoreEventRequest $request, ImageService $imageService)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);

        if ($request->hasFile('default_img')) {
            $uploaded = $imageService->upload($request->file('default_img'), 'events');
            $data['default_img'] = $uploaded['original'];
        }

        $event = Event::create($data + ['created_by' => auth()->id()]);

        return redirect()->route('admin.events.index')->with('success', 'Event created successfully.');
    }

    public function edit(int $id)
    {
        $event = Event::findOrFail($id);
        $categories = CategoryEvent::where('is_active', true)->get();
        $villages = VillageDetail::active()->get();
        return view('admin.events.edit', compact('event', 'categories', 'villages'));
    }

    public function update(StoreEventRequest $request, int $id, ImageService $imageService)
    {
        $event = Event::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('default_img')) {
            $uploaded = $imageService->upload($request->file('default_img'), 'events', $event->default_img);
            $data['default_img'] = $uploaded['original'];
        }

        $event->update($data);
        return redirect()->route('admin.events.index')->with('success', 'Event updated successfully.');
    }

    public function destroy(int $id)
    {
        Event::destroy($id);
        return response()->json(['success' => true]);
    }

    public function toggle(int $id)
    {
        $event = Event::findOrFail($id);
        $event->is_active = !$event->is_active;
        $event->save();
        return response()->json(['success' => true, 'is_active' => $event->is_active]);
    }
}
