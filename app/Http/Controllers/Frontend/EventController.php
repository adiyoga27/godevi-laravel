<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\CategoryEvent;
use App\Models\Event;
use App\Models\VillageDetail;
use App\Services\SeoService;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request, SeoService $seo)
    {
        $seo->set('Events', 'Explore Balinese cultural events, ceremonies, and festivals in traditional villages.');

        $query = Event::active()->with(['category', 'village', 'images']);

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }
        if ($request->filled('village')) {
            $query->whereHas('village', fn($q) => $q->where('slug', $request->village));
        }
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        $events = $query->orderBy('date_event', 'asc')->paginate(12);
        $categories = CategoryEvent::where('is_active', true)->get();
        $villages = VillageDetail::active()->get();

        return view('frontend.events.index', compact('events', 'categories', 'villages'));
    }

    public function show(string $slug, SeoService $seo)
    {
        $event = Event::active()->where('slug', $slug)
            ->with(['category', 'village', 'translations', 'images', 'reviews' => fn($q) => $q->approved()])
            ->withAvg('reviews as avg_rating', 'rating')
            ->withCount('reviews')
            ->firstOrFail();

        $seo->set($event->name, $event->meta_description ?? $event->description, $event->default_img, 'website');

        $related = Event::active()->where('category_id', $event->category_id)
            ->where('id', '!=', $event->id)
            ->take(3)->get();

        return view('frontend.events.show', compact('event', 'related'));
    }

    public function checkAvailability(Request $request, int $id)
    {
        $event = Event::findOrFail($id);
        $pax = (int) $request->pax;
        if ($event->capacity && $pax > $event->capacity) {
            return response()->json(['available' => false, 'message' => 'Not enough capacity.']);
        }
        return response()->json(['available' => true]);
    }
}
