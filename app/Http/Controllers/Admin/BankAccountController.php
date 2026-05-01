<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\VillageDetail;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BankAccountController extends Controller
{
    public function index()
    {
        return view('admin.bank-accounts.index');
    }

    public function getData(Request $request)
    {
        $query = BankAccount::with('village')
            ->select(['id', 'village_id', 'bank_name', 'bank_acc_name', 'bank_acc_no', 'is_active', 'created_at']);

        return DataTables::of($query)
            ->addColumn('village', fn($row) => $row->village?->village_name)
            ->editColumn('is_active', fn($row) => $row->is_active
                ? '<span class="badge badge-success">Active</span>'
                : '<span class="badge badge-secondary">Inactive</span>')
            ->addColumn('action', fn($row) => view('admin.bank-accounts._actions', ['row' => $row])->render())
            ->rawColumns(['is_active', 'action'])
            ->make(true);
    }

    public function create()
    {
        $villages = VillageDetail::active()->get();
        return view('admin.bank-accounts.create', compact('villages'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'village_id' => 'required|exists:village_details,id',
            'bank_name' => 'required|string|max:255',
            'bank_acc_name' => 'required|string|max:255',
            'bank_acc_no' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->has('is_active');

        BankAccount::create($data);

        return redirect()->route('admin.bank-accounts.index')->with('success', 'Bank account created successfully.');
    }

    public function edit(int $id)
    {
        $bankAccount = BankAccount::findOrFail($id);
        $villages = VillageDetail::active()->get();
        return view('admin.bank-accounts.edit', compact('bankAccount', 'villages'));
    }

    public function update(Request $request, int $id)
    {
        $bankAccount = BankAccount::findOrFail($id);

        $data = $request->validate([
            'village_id' => 'required|exists:village_details,id',
            'bank_name' => 'required|string|max:255',
            'bank_acc_name' => 'required|string|max:255',
            'bank_acc_no' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->has('is_active');

        $bankAccount->update($data);
        return redirect()->route('admin.bank-accounts.index')->with('success', 'Bank account updated successfully.');
    }

    public function destroy(int $id)
    {
        BankAccount::destroy($id);
        return response()->json(['success' => true]);
    }
}
