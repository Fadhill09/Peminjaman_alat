<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $role = $request->role;

        $users = User::when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%$search%")
                    ->orWhere('nama', 'like', "%$search%")
                    ->orWhere('role', 'like', "%$search%");
            });
        })
            ->when($role, function ($query) use ($role) {
                $query->where('role', $role);
            })
            ->paginate(10)
            ->withQueryString();

        return view('admin.user', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,petugas,peminjam',
        ]);

        $data['password'] = Hash::make($data['password']);

        $user = User::create($data); // ← ini penting

        logActivity('create', 'Menambah user: ' . $user->nama);

        return back();
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'nama' => 'required|string',
            'username' => [
                'required',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'role' => 'required|in:admin,petugas,peminjam',
            'password' => 'nullable|min:6',
        ]);

        $data = [
            'nama' => $request->nama,
            'username' => $request->username,
            'role' => $request->role,
        ];

        // kalau password diisi → update
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        logActivity('update', 'Update user: ' . $user->nama);


        return redirect()->back()->with('success', 'User berhasil diupdate');
    }

    public function destroy(User $user)
    {
        $nama = $user->nama;

        $user->delete();

        logActivity('delete', 'Hapus user: ' . $nama);

        return back();
    }
}
