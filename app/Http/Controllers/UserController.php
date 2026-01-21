<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * LIST USER + SEARCH + PAGINATION
     */
    public function index(Request $request)
    {
        $query = User::with('role')->orderBy('id', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return view('admin.users.index', [
            'title'    => 'Data User',
            'menuUser' => 'DataUser',
            'users'    => $query->paginate(10)->withQueryString()
        ]);
    }

    /**
     * FORM CREATE USER
     */
    public function create()
    {
        return view('admin.users.create', [
            'title' => 'Tambah User',
            'roles' => Role::orderBy('name')->get()
        ]);
    }

    /**
     * SIMPAN USER BARU
     */
    public function store(Request $request)
    {
        $request->validate([
            'role_id'  => 'required|exists:roles,id',
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'phone'    => 'nullable|string|max:20',
        ]);

        User::create([
            'role_id'  => $request->role_id,
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'phone'    => $request->phone,
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil ditambahkan');
    }

    /**
     * DETAIL USER
     */
    public function show($id)
    {
        return view('admin.users.show', [
            'title' => 'Detail User',
            'user'  => User::with('role')->findOrFail($id)
        ]);
    }

    /**
     * FORM EDIT USER
     */
    public function edit($id)
    {
        return view('admin.users.edit', [
            'title' => 'Edit User',
            'user'  => User::findOrFail($id),
            'roles' => Role::orderBy('name')->get()
        ]);
    }

    /**
     * UPDATE USER
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'role_id'  => 'required|exists:roles,id',
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'phone'    => 'nullable|string|max:20',
            'password' => 'nullable|min:6',
        ]);

        $data = [
            'role_id' => $request->role_id,
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil diperbarui');
    }

        /**
     * PRINT USER
     */
    public function print(Request $request)
    {
        $query = User::with('role')->orderBy('id', 'desc');

        // ikut search kalau ada
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")    
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return view('admin.users.print', [
            'title' => 'Print Data User',
            'users' => $query->get() // ⬅️ TANPA paginate
        ]);
    }

    /**
     * HAPUS USER
     */
    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil dihapus');
    }
}