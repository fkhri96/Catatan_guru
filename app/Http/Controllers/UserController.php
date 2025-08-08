<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Exports\UserExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class UserController extends Controller
{
  public function index()
{
    $data = [
        'title' => 'Data User',
        'menuAdminUser' => 'active',
        'users' => User::with('tugas')->orderBy('role', 'asc')->get(),
    ];

    return view('admin.user.index', $data);
}



    public function create()
    {
        $data = [
            'title'         => 'Tambah Data User',
            'menuAdminUser' => 'active',

        ];

        return view('admin.user.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'                  => 'required',
            'email'                 => 'required|email|unique:users,email',
            'role'                  => 'required',
            'password'              => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ], [
            'nama.required'                  => 'Nama Tidak Boleh Kosong',
            'email.required'                 => 'Email Tidak Boleh Kosong',
            'email.email'                    => 'Format Email Tidak Valid',
            'email.unique'                   => 'Email Sudah Terdaftar',
            'role.required'                  => 'Role Harus Dipilih',
            'password.required'              => 'Password Tidak Boleh Kosong',
            'password.min'                   => 'Password Minimal 8 Karakter',
            'password.confirmed'             => 'Konfirmasi Password Tidak Sesuai',
            'password_confirmation.required' => 'Password Konfirmasi Tidak Boleh Kosong',
        ]);

        $user = new User();
        $user->nama     = $request->nama;
        $user->email    = $request->email;
        $user->role     = $request->role;
        $user->password = Hash::make($request->password);
        $user->is_tugas = false;
        $user->save();

return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        $data = [
            'title'         => 'Edit Data User',
            'menuAdminUser' => 'active',
            'user'          => $user,
        ];

        return view('admin.user.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'     => 'required',
            'email'    => 'required|email|unique:users,email,' . $id,
            'role'     => 'required',
            'password' => 'nullable|min:8|confirmed',
        ], [
            'nama.required'      => 'Nama Tidak Boleh Kosong',
            'email.required'     => 'Email Tidak Boleh Kosong',
            'email.email'        => 'Format Email Tidak Valid',
            'email.unique'       => 'Email Sudah Terdaftar',
            'role.required'      => 'Role Harus Dipilih',
            'password.min'       => 'Password Minimal 8 Karakter',
            'password.confirmed' => 'Konfirmasi Password Tidak Sesuai',
        ]);

        $user = User::findOrFail($id);
        $user->nama  = $request->nama;
        $user->email = $request->email;
        $user->role  = $request->role;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

       return redirect()->route('user.index')->with('success', 'User berhasil diperbarui');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

     return redirect()->route('user.index')->with('success', 'User berhasil dihapus');
    }

     public function exportExcel()
    {
        $filename = Carbon::now()->format('d-m-Y_H.i.s');
        return Excel::download(new UserExport, 'DataUser_ ' . $filename . '.xlsx');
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
