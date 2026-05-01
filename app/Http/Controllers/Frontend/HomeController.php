<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Event;
use App\Models\Homestay;
use App\Models\Package;
use App\Models\Review;
use App\Models\Slider;
use App\Models\VillageDetail;
use App\Services\SeoService;

class HomeController extends Controller
{
    public function index(SeoService $seo)
    {
        $seo->set('Home', 'Discover authentic Bali village experiences with GODEVI.');

        $sliders = Slider::active()->ordered()->get();

        $events = Event::active()->with(['category', 'village', 'images'])->latest()->take(6)->get();

        $homestays = Homestay::active()->with(['category', 'village', 'images'])->latest()->take(6)->get();

        $packages = Package::active()->with(['category', 'village', 'images'])->latest()->take(6)->get();

        $posts = BlogPost::published()->with(['author', 'category'])->latest('published_at')->take(3)->get();

        $villages = VillageDetail::active()->get();

        $reviews = Review::approved()->with('user')->latest()->take(6)->get();

        return view('frontend.home.index', compact('sliders', 'events', 'homestays', 'packages', 'posts', 'villages', 'reviews'));
    }
}
