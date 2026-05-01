<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Event;
use App\Models\Homestay;
use App\Models\Package;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $todayBookings = Booking::whereDate('created_at', today())->count();
        $monthRevenue = Booking::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->whereIn('payment_status', ['paid', 'confirmed'])
            ->sum('total_amount');
        $pendingPayments = Booking::where('payment_status', 'pending')->count();
        $totalActive = Event::active()->count() + Homestay::active()->count() + Package::active()->count();

        $last30Days = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $last30Days[$date->format('M d')] = Booking::whereDate('created_at', $date)->count();
        }

        $bookingBreakdown = [
            'Events' => Booking::where('bookable_type', Event::class)->count(),
            'Homestays' => Booking::where('bookable_type', Homestay::class)->count(),
            'Packages' => Booking::where('bookable_type', Package::class)->count(),
        ];

        $recentBookings = Booking::with('bookable')->latest()->take(10)->get();

        return view('admin.dashboard.index', compact(
            'todayBookings', 'monthRevenue', 'pendingPayments', 'totalActive',
            'last30Days', 'bookingBreakdown', 'recentBookings'
        ));
    }
}
