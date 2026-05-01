<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BookingController extends Controller
{
    public function index() { return view('admin.bookings.index'); }

    public function getData(Request $request)
    {
        $query = Booking::with('bookable');

        if (!auth()->user()->hasRole('admin')) {
            $user = auth()->user();
            $eventIds = \App\Models\Event::where('village_id', $user->villageDetail?->id)->pluck('id');
            $homestayIds = \App\Models\Homestay::where('village_id', $user->villageDetail?->id)->pluck('id');
            $packageIds = \App\Models\Package::where('village_id', $user->villageDetail?->id)->pluck('id');

            $query->where(function($q) use ($eventIds, $homestayIds, $packageIds) {
                $q->where(fn($sub) => $sub->where('bookable_type', \App\Models\Event::class)->whereIn('bookable_id', $eventIds))
                  ->orWhere(fn($sub) => $sub->where('bookable_type', \App\Models\Homestay::class)->whereIn('bookable_id', $homestayIds))
                  ->orWhere(fn($sub) => $sub->where('bookable_type', \App\Models\Package::class)->whereIn('bookable_id', $packageIds));
            });
        }

        if ($request->filled('status')) $query->where('payment_status', $request->status);

        return DataTables::of($query)
            ->addColumn('item_name', fn($r) => $r->item_name)
            ->editColumn('total_amount', fn($r) => number_format($r->total_amount, 0, ',', '.'))
            ->editColumn('payment_status', fn($r) => view('admin.bookings._status', ['status' => $r->payment_status])->render())
            ->addColumn('action', fn($r) => view('admin.bookings._actions', ['row' => $r])->render())
            ->rawColumns(['payment_status', 'action'])
            ->make(true);
    }

    public function show(int $id)
    {
        $booking = Booking::with(['bookable', 'payment'])->findOrFail($id);
        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $request->validate(['status' => ['required', 'in:confirmed,cancelled,refunded']]);
        $booking = Booking::findOrFail($id);
        $booking->payment_status = $request->status;
        $booking->save();
        return response()->json(['success' => true]);
    }
}
