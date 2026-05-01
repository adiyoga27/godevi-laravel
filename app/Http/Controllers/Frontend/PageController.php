<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Event;
use App\Models\Homestay;
use App\Models\OurTeam;
use App\Models\Package;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function services()
    {
        return view('frontend.services');
    }

    public function faq()
    {
        return view('frontend.faq');
    }

    public function terms()
    {
        return view('frontend.terms');
    }

    public function companyProfile()
    {
        return view('frontend.company-profile');
    }

    public function ourTeam()
    {
        $members = OurTeam::active()->get();
        return view('frontend.our-team', compact('members'));
    }

    public function ourPartner()
    {
        return view('frontend.our-partner');
    }

    public function founding()
    {
        $members = OurTeam::active()->get();
        return view('frontend.founding', compact('members'));
    }

    public function boardExpert()
    {
        $members = OurTeam::active()->get();
        return view('frontend.board-expert', compact('members'));
    }

    public function portfolio()
    {
        $items = \App\Models\Portfolio::latest()->get();
        return view('frontend.portfolio', compact('items'));
    }

    public function certificate($id)
    {
        $certificate = \App\Models\Certificate::findOrFail($id);
        return view('frontend.certificate', compact('certificate'));
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function search(Request $request)
    {
        $query = $request->input('q');

        $events = Event::active()
            ->where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->limit(10)
            ->get();

        $homestays = Homestay::active()
            ->where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->limit(10)
            ->get();

        $packages = Package::active()
            ->where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->limit(10)
            ->get();

        $posts = BlogPost::published()
            ->where('title', 'like', "%{$query}%")
            ->orWhere('content', 'like', "%{$query}%")
            ->limit(10)
            ->get();

        return view('frontend.search', compact('events', 'homestays', 'packages', 'posts', 'query'));
    }
}
