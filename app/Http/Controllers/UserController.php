<?php

namespace App\Http\Controllers;

use App\Exports\UserExport;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Request as FacadesRequest;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{


    public function store(Request $request) //class yang digunakna untuk mengambil value req, form(post/get)
    {
        $request->validate(
            [
                'first_name' => 'required|min:3',
                'last_name' => 'required|min:3',
                'email' => 'required|email:dns',
                'password' => 'required|min:8',
            ],
            [
                'first_name.required' => 'Nama depan harus diisi',
                'first_name.min' => 'Nama depan harus berisi minimal 3 karakter',
                'last_name.required' => 'Nama belakang harus diisi',
                'last_name.min' => 'Nama belakang harus berisi 3 karakter',
                'email.required' => 'Email harus diisi',
                'email.email' => 'Email harus diisi dengan data valid',
                'password.required' => 'Password harus diisi',
                'password.min' => 'Password harus berisi 8 karakter unik',
            ],
        );

        $createUser = User::create([
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);
        if ($createUser) {
            // redirect() = move page, route() = rute, with() = mengirin data session, biasanya notif
            return redirect()->route('login')->with('ok', 'Berhasil membuat akun');
        } else {
            // back() = kembali
            return redirect()->back()->with('error', 'Gagal! Silahkan coba lagi');
        };
    }
    public function login(Request $request)
    {
        $request->validate(
            [
                'email' => 'required',
                'password' => 'required'
            ],
            [
                'email.required' => 'Email wajib diisi',
                'password.required' => 'Password wajib diisi'
            ]
        );

        $data = $request->only(['email', 'password']);


        if (Auth::attempt($data)) {
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Login Berhasil dilakukan!');
            }elseif(Auth::user()->role == 'staff'){
                return redirect()->route('staff.promos.index')->with('login', 'Login Berhasil dilakukan!');
            } else {
                return redirect()->route('home')->with('success', 'Login berhasil dilakukan!');
            }
        } else {
            return redirect()->back()->with('error', 'Gagal login! Coba lagi');
        };
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Anda berhasil logout! Silahkan login kembali untuk akses lengkap');
    }

    public function index()
    {
        $users = User::whereIn('role', ['admin', 'staff'])->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function storeStaff(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email:dns|unique:users,email',
            'password' => 'required|min:8'
        ], [
            'name.required' => 'Nama wajib diisi!',
            'name.min' => 'Jumlah nama minimal 8 karakter!',
            'email.required' => 'Email wajib diisi!',
            'email.email' => 'Email harus diisi dengan data valid',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password harus berisi 8 karakter unik',
        ]);

        $createUser = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'staff'
        ]);

        if ($createUser) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil Menambahkan Staff!');
        } else {
            return redirect()->back()->with('error', 'Gagal! Silahkan coba lagi');
        }
    }

    public function edit($id)
    {
        $user = User::Find($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email:dns',
            'password' => 'nullable|min:8'
        ], [
            'name.required' => 'Nama wajib diisi!',
            'name.min' => 'Jumlah nama minimal 3 karakter!',
            'email.required' => 'Email wajib diisi!',
            'email.email' => 'Email harus diisi dengan data valid',
            'password.min' => 'Password harus berisi minimal 8 karakter unik',
        ]);

        $user = User::findOrFail($id);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // $user->role = 'staff';

        if ($user->save()) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil mengubah data');
        } else {
            return redirect()->back()->with('error', 'Gagal! Silahkan coba lagi');
        }
    }

    // public function storeStaff(Request $request)
    // {
    //     $request->validate(['name' => 'required|min:3', 'email' => 'required|email:dns', 'password' => 'required|min:8'], ['name.required' => 'Nama wajib diisi!', 'name.min' => 'Jumlah nama minimal 8 karakter!', 'email.required' => 'Email wajib diisi!', 'email.email' => 'Email harus diisi dengan data valid', 'password.required' => 'Password harus diisi', 'password.min' => 'Password harus berisi 8 karakter unik',]);
    //     $createUser = User::create(['name' => $request->name, 'email' => $request->email, 'password' => Hash::make($request->password), 'role' => 'staff']);
    //     if ($createUser) {
    //         return redirect()->route('admin.users.index')->with('success', 'Berhasil Menambahkan Staff!');
    //     } else {
    //         return redirect()->back()->with('error', 'Gagal! Silahkan coba lagi');
    //     }
    // }

    public function destroy($id)
    {
        $user = User::where('id', $id)->delete();

        if ($user) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil menghapus data');
        } else {
            return redirect()->back()->with('error', 'Gagal! Silahkan coba lagi');
        }
    }
    public function exportExcel()
    {
        $file_name = 'User_list'.'.xlsx';
        return Excel::download(new UserExport, $file_name);
    }
    public function deletePermanent($id)
    {
        $deleteUser = User::where('id', $id)->forceDelete();
        if ($deleteUser) {
            return redirect()->route('admin.users.trash')->with('success', 'Data berhasil dihapus!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    public function restore($id)
    {
        $user = User::withTrashed()->where('id', $id)->restore();
        if ($user) {
            return redirect()->route('admin.users.index')->with('success', 'Data berhasil dipulihkan!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }
    public function trash()
    {
        // onlyTrashed() mengambil data yang sudah dihapus dengan fungsi soft delete/ destroy
        $users = User::onlyTrashed()->get();
        return view('admin.users.trash', compact('users'));
    }
};
