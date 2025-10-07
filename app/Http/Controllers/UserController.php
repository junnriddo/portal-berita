<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        // Cek role pake if aja
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized.');
        }

        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function updateRole(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized.');
        }

        $request->validate([
            'role' => 'required|in:member,editor,admin',
        ]);

        $user = User::findOrFail($id);
        $user->role = $request->role;
        $user->save();

        return redirect()->route('users.index')->with('success', 'Role berhasil diupdate.');
    }

    public function destroy($id)
{
    $user = User::findOrFail($id);

    // Biar aman: admin jangan bisa hapus dirinya sendiri
    if (auth()->id() == $user->id) {
        return redirect()->back()->with('error', 'Tidak bisa menghapus diri sendiri.');
    }

    // Hapus user
    $user->delete();

    return redirect()->back()->with('success', 'User berhasil dihapus.');
}

}
