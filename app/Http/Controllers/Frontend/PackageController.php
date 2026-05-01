<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\CategoryPackage;
use App\Models\Package;
use App\Models\VillageDetail;
use App\Services\SeoService;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request, SeoService $seo)
    {
        $seo->set('Tour Packages', 'Explore Bali with curated tour packages through authentic villages.');

        $query = Package::active()->with(['category', 'village', 'images']);

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }
        if ($request->filled('village')) {
            $query->whereHas('village', fn($q) => $q->where('slug', $request->village));
        }
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_asc' => $query->orderBy('price', 'asc'),
                'price_desc' => $query->orderBy('price', 'desc'),
                'newest' => $query->latest(),
                default => $query->latest(),
            };
        }

        $packages = $query->paginate(12);
        $categories = CategoryPackage::where('is_active', true)->get();
        $villages = VillageDetail::active()->get();

        return view('frontend.packages.index', compact('packages', 'categories', 'villages'));
    }

    public function show(string $slug, SeoService $seo)
    {
        $package = Package::active()->where('slug', $slug)
            ->with(['category', 'village', 'translations', 'images', 'reviews' => fn($q) => $q->approved()])
            ->withAvg('reviews as avg_rating', 'rating')
            ->withCount('reviews')
            ->firstOrFail();

        $seo->set($package->name, $package->meta_description ?? $package->description, $package->default_img);

        $related = Package::active()->where('category_id', $package->category_id)
            ->where('id', '!=', $package->id)->take(3)->get();

        return view('frontend.packages.show', compact('package', 'related'));
    }
}
