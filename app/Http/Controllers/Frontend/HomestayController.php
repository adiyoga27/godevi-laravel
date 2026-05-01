<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\CategoryHomestay;
use App\Models\Homestay;
use App\Models\VillageDetail;
use App\Services\SeoService;
use Illuminate\Http\Request;

class HomestayController extends Controller
{
    public function index(Request $request, SeoService $seo)
    {
        $seo->set('Homestays', 'Stay in authentic Balinese village homestays. Experience local life firsthand.');

        $query = Homestay::active()->with(['category', 'village', 'images']);

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }
        if ($request->filled('village')) {
            $query->whereHas('village', fn($q) => $q->where('slug', $request->village));
        }
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $homestays = $query->latest()->paginate(12);
        $categories = CategoryHomestay::where('is_active', true)->get();
        $villages = VillageDetail::active()->get();

        return view('frontend.homestay.index', compact('homestays', 'categories', 'villages'));
    }

    public function show(string $slug, SeoService $seo)
    {
        $homestay = Homestay::active()->where('slug', $slug)
            ->with(['category', 'village', 'translations', 'images', 'reviews' => fn($q) => $q->approved()])
            ->withAvg('reviews as avg_rating', 'rating')
            ->withCount('reviews')
            ->firstOrFail();

        $seo->set($homestay->name, $homestay->meta_description ?? $homestay->description, $homestay->default_img);

        return view('frontend.homestay.show', compact('homestay'));
    }

    public function calculatePrice(Request $request)
    {
        $request->validate([
            'homestay_id' => ['required', 'exists:homestay,id'],
            'checkin' => ['required', 'date'],
            'checkout' => ['required', 'date', 'after:checkin'],
            'guests' => ['required', 'integer', 'min:1'],
        ]);

        $homestay = Homestay::findOrFail($request->homestay_id);
        $checkin = \Carbon\Carbon::parse($request->checkin);
        $checkout = \Carbon\Carbon::parse($request->checkout);
        $nights = $checkin->diffInDays($checkout) ?: 1;
        $pricePerNight = $homestay->price_per_night - $homestay->discount;
        $total = $nights * max(0, $pricePerNight);

        return response()->json([
            'nights' => $nights,
            'price_per_night' => $pricePerNight,
            'total' => $total,
        ]);
    }
}
