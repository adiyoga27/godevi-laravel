<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index() { return view('admin.users.index'); }

    public function getData()
    {
        $query = User::with('roles')->select(['id', 'name', 'email', 'phone', 'is_active', 'created_at']);
        return DataTables::of($query)
            ->addColumn('roles', fn($r) => $r->roles->pluck('name')->implode(', '))
            ->editColumn('is_active', fn($r) => $r->is_active
                ? '<span class="badge badge-success">Active</span>'
                : '<span class="badge badge-danger">Inactive</span>')
            ->addColumn('action', fn($r) => view('admin.users._actions', ['row' => $r])->render())
            ->rawColumns(['is_active', 'action'])
            ->make(true);
    }

    public function create() { return view('admin.users.create', ['roles' => Role::all()]); }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'email' => ['required', 'email', 'unique:users'],
            'password' => ['required', 'min:8'],
            'role' => ['required', 'exists:roles,name'],
        ]);
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);
        $user->assignRole($validated['role']);
        return redirect()->route('admin.users.index')->with('success', 'User created.');
    }

    public function edit(int $id) { return view('admin.users.edit', ['user' => User::with('roles')->findOrFail($id), 'roles' => Role::all()]); }

    public function update(Request $request, int $id)
    {
        $user = User::findOrFail($id);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'email' => ['required', 'email', 'unique:users,email,' . $id],
            'password' => ['nullable', 'min:8'],
            'role' => ['required', 'exists:roles,name'],
            'is_active' => ['boolean'],
        ]);
        $data = collect($validated)->except(['password', 'role'])->toArray();
        if ($validated['password']) $data['password'] = Hash::make($validated['password']);
        $user->update($data);
        $user->syncRoles($validated['role']);
        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function destroy(int $id) { User::destroy($id); return response()->json(['success' => true]); }
}
