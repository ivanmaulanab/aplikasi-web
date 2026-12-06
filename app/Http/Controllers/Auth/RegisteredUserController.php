<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'role'     => ['nullable', Rule::in(['mahasiswa', 'dosen', 'staf', 'peminjam'])],
            'nim'      => ['nullable', 'string', 'max:50'],
            'prodi'    => ['nullable', 'string', 'max:100'],
            'fakultas' => ['nullable', 'string', 'max:100'],
            'no_telp'  => ['nullable', 'string', 'max:25'],
            'password' => ['required', 'confirmed', 'min:6'],
        ]);

        $role = $validated['role'] ?? 'mahasiswa';
        $statusAkun = match ($role) {
            'dosen' => 'Dosen Aktif',
            'staf' => 'Staf Kampus',
            default => 'Mahasiswa Aktif',
        };

        $user = User::create([
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'password'    => Hash::make($validated['password']),
            'role'        => $role,
            'roles'       => ['user'],
            'nim'         => $validated['nim'] ?? null,
            'prodi'       => $validated['prodi'] ?? null,
            'fakultas'    => $validated['fakultas'] ?? null,
            'no_telp'     => $validated['no_telp'] ?? null,
            'status_akun' => $statusAkun,
        ]);

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
