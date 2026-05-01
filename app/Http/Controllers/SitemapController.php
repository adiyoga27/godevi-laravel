<?php
namespace App\Http\Controllers;
use App\Models\BlogPost;
use App\Models\Event;
use App\Models\Homestay;
use App\Models\Package;
use App\Models\VillageDetail;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    public function index()
    {
        $sitemap = Sitemap::create()
            ->add(Url::create('/')->setPriority(1.0))
            ->add(Url::create('/events')->setPriority(0.9))
            ->add(Url::create('/homestays')->setPriority(0.9))
            ->add(Url::create('/tour-packages')->setPriority(0.9))
            ->add(Url::create('/blog')->setPriority(0.9))
            ->add(Url::create('/villages')->setPriority(0.9));

        $events = Event::active()->get();
        foreach ($events as $event) {
            $sitemap->add(Url::create('/events/' . $event->slug)->setPriority(0.8));
        }

        $homestays = Homestay::active()->get();
        foreach ($homestays as $h) {
            $sitemap->add(Url::create('/homestays/' . $h->slug)->setPriority(0.8));
        }

        $packages = Package::active()->get();
        foreach ($packages as $p) {
            $sitemap->add(Url::create('/tour-packages/' . $p->slug)->setPriority(0.8));
        }

        $posts = BlogPost::published()->get();
        foreach ($posts as $post) {
            $sitemap->add(Url::create('/blog/' . $post->slug)->setPriority(0.7));
        }

        $villages = VillageDetail::active()->get();
        foreach ($villages as $v) {
            $sitemap->add(Url::create('/villages/' . $v->slug)->setPriority(0.9));
        }

        return $sitemap->toResponse(request());
    }

    public function robots()
    {
        return response("User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /checkout/\nDisallow: /bookings/\nSitemap: " . url('/sitemap.xml'))
            ->header('Content-Type', 'text/plain');
    }
}
