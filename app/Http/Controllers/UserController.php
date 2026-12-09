<?php

namespace App\Http\Controllers;

use App\Exports\UserExport;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('role')->orderBy('nama')->get();

        return view('admin.user.index', [
            'title' => 'Data User',
            'menuAdminUser' => 'active',
            'users' => $users,
        ]);
    }

    public function create()
    {
        return view('admin.user.create', [
            'title' => 'Tambah Data User',
            'menuAdminUser' => 'active',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:Admin,Guru',
            'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid, gunakan alamat email lengkap.',
            'email.unique' => 'Email sudah terdaftar, gunakan alamat email lain.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role hanya boleh Admin atau Guru.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok dengan password.',
            'password_confirmation.required' => 'Konfirmasi password wajib diisi.',
        ]);

        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('admin.user.edit', [
            'title' => 'Edit Data User',
            'menuAdminUser' => 'active',
            'user' => $user,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:Admin,Guru',
            'password' => 'nullable|min:8|confirmed',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid, gunakan alamat email lengkap.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role hanya boleh Admin atau Guru.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = User::findOrFail($id);
        $user->nama = $request->nama;
        $user->email = $request->email;
        $user->role = $request->role;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('user.index')->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if ((int) $id === (int) Auth::id()) {
            return redirect()->route('user.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang aktif digunakan.');
        }

        $user = User::findOrFail($id);
        $nama = $user->nama;
        $user->delete();

        return redirect()->route('user.index')->with('success', "User {$nama} berhasil dihapus.");
    }

    public function exportExcel()
    {
        $filename = Carbon::now()->format('d-m-Y_H.i.s');
        return Excel::download(new UserExport, 'DataUser_' . $filename . '.xlsx');
    }

    public function exportPdf()
    {
        $data = [
            'user' => User::orderBy('role', 'asc')->get(),
            'tanggal' => Carbon::now()->isoFormat('D MMMM Y'),
            'jam' => Carbon::now()->format('H:i:s'),
        ];

        $filename = Carbon::now()->format('d-m-Y_H.i.s');
        $pdf = Pdf::loadView('admin.user.pdf', $data);
        return $pdf->download('DataUser_' . $filename . '.pdf');
    }
}
