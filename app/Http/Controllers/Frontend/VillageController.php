<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Homestay;
use App\Models\Package;
use App\Models\VillageDetail;
use App\Services\SeoService;

class VillageController extends Controller
{
    public function index(SeoService $seo)
    {
        $seo->set('Villages', 'Discover traditional Balinese villages — each with unique culture and experiences.');
        $villages = VillageDetail::active()->paginate(12);
        return view('frontend.villages.index', compact('villages'));
    }

    public function show(string $slug, SeoService $seo)
    {
        $village = VillageDetail::active()->where('slug', $slug)->firstOrFail();
        $seo->set($village->village_name, $village->meta_description ?? $village->description, $village->default_img);

        $events = Event::active()->where('village_id', $village->id)->take(6)->get();
        $homestays = Homestay::active()->where('village_id', $village->id)->take(6)->get();
        $packages = Package::active()->where('village_id', $village->id)->take(6)->get();

        return view('frontend.villages.show', compact('village', 'events', 'homestays', 'packages'));
    }
}
