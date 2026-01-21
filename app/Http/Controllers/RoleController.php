<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $query = Role::orderBy('id', 'desc');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        return view('admin.roles.index', [
            'title' => 'Data Role',
            'roles' => $query->paginate(10)->withQueryString()
        ]);
    }

    public function create()
    {
        return view('admin.roles.create', [
            'title' => 'Tambah Role'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:50|unique:roles,name',
        ]);

        Role::create([
            'name' => $request->name
        ]);

        return redirect()->route('roles.index')
            ->with('success', 'Role berhasil ditambahkan');
    }

    public function show($id)
    {
        return view('admin.roles.show', [
            'title' => 'Detail Role',
            'role'  => Role::findOrFail($id)
        ]);
    }

    public function edit($id)
    {
        return view('admin.roles.edit', [
            'title' => 'Edit Role',
            'role'  => Role::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'name' => 'required|max:50|unique:roles,name,' . $role->id,
        ]);

        $role->update([
            'name' => $request->name
        ]);

        return redirect()->route('roles.index')
            ->with('success', 'Role berhasil diperbarui');
    }
}