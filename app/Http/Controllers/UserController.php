<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.users', compact('users'));
    }

    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:superadmin,user'
        ]);

        $user = User::findOrFail($id);
        
        if ($user->id === auth()->user()->id) {
            return redirect()->back()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri!');
        }

        $user->update(['role' => $request->role]);

        return redirect()->back()->with('success', 'Role pengguna berhasil diperbarui!');
    }
}

