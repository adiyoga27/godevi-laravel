<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ReviewController extends Controller
{
    public function index()
    {
        return view('admin.reviews.index');
    }

    public function getData(Request $request)
    {
        $query = Review::with('user')
            ->select(['id', 'reviewable_type', 'reviewable_id', 'user_id', 'rating', 'comment', 'is_approved', 'created_at']);

        return DataTables::of($query)
            ->addColumn('user', fn($row) => $row->user?->name)
            ->addColumn('reviewable', fn($row) => class_basename($row->reviewable_type) . ' #' . $row->reviewable_id)
            ->addColumn('rating', fn($row) => str_repeat('★', $row->rating) . str_repeat('☆', 5 - $row->rating))
            ->addColumn('status', fn($row) => view('admin.reviews._status', ['row' => $row])->render())
            ->addColumn('action', fn($row) => view('admin.reviews._actions', ['row' => $row])->render())
            ->rawColumns(['rating', 'status', 'action'])
            ->make(true);
    }

    public function destroy(int $id)
    {
        Review::destroy($id);
        return response()->json(['success' => true]);
    }
}
