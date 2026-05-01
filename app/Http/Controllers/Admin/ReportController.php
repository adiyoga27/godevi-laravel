<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'month');
        $query = Booking::with('bookable');

        if ($period === 'today') {
            $query->whereDate('created_at', today());
        } elseif ($period === 'week') {
            $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($period === 'month') {
            $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
        } elseif ($period === 'year') {
            $query->whereYear('created_at', now()->year);
        }

        $bookings = $query->latest()->get();
        $totalRevenue = $bookings->whereIn('payment_status', ['paid', 'confirmed'])->sum('total_amount');
        $totalBookings = $bookings->count();

        return view('admin.reports.index', compact('bookings', 'totalRevenue', 'totalBookings', 'period'));
    }
}
