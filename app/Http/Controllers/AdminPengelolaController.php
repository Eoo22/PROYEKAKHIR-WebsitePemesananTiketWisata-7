<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminPengelolaController extends Controller
{
    private function passwordRules(): array
    {
        return ['required', 'string', 'min:8', 'regex:/[A-Z]/', 'regex:/[^a-zA-Z0-9\s]/'];
    }

    public function store(Request $request)
    {
        $existingActive = User::where('is_pengelola_active', true)->first();
        if ($existingActive) {
            return back()->withErrors([
                'pengelola_error' => "Pembuatan akun pengelola kedua diblokir! Saat ini sudah ada 1 akun pengelola aktif ({$existingActive->email}). Gunakan fitur Ganti Pengelola Aktif untuk menggantinya.",
            ]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email:rfc,dns', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => $this->passwordRules(),
        ], [
            'email.email' => 'Format email pengelola tidak valid atau domain tidak dapat diverifikasi.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.regex' => 'Kata sandi wajib mengandung minimal 1 huruf kapital (A-Z) dan 1 simbol.',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'] ?? null,
                    'password' => Hash::make($validated['password']),
                    'is_active' => true,
                    'is_pengelola_active' => true,
                ]);
                $user->assignRole('Pengelola Wisata');
            });
        } catch (QueryException $e) {
            return back()->withErrors([
                'pengelola_error' => 'Gagal membuat akun pengelola: batasan maksimal 1 akun pengelola aktif pada database.',
            ]);
        }

        return back()->with('success', 'Akun Pengelola Wisata aktif berhasil dibuat.');
    }

    public function replace(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email:rfc,dns', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => $this->passwordRules(),
        ], [
            'email.email' => 'Format email pengelola tidak valid atau domain tidak dapat diverifikasi.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.regex' => 'Kata sandi wajib mengandung minimal 1 huruf kapital (A-Z) dan 1 simbol.',
        ]);

        $newUser = DB::transaction(function () use ($validated) {
            $oldPengelolaIds = User::role('Pengelola Wisata')->pluck('id');

            // Nonaktifkan seluruh pengelola sebelumnya agar constraint 1 aktif tetap terjaga
            User::where('is_pengelola_active', true)->update([
                'is_active' => false,
                'is_pengelola_active' => false,
            ]);

            if ($oldPengelolaIds->isNotEmpty()) {
                User::whereIn('id', $oldPengelolaIds)->update([
                    'is_active' => false,
                    'is_pengelola_active' => false,
                ]);
            }

            $newUser = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'password' => Hash::make($validated['password']),
                'is_active' => true,
                'is_pengelola_active' => true,
            ]);
            $newUser->assignRole('Pengelola Wisata');

            // Alihkan pengelolaan destinasi dari pengelola lama ke pengelola aktif baru
            if ($oldPengelolaIds->isNotEmpty()) {
                Destination::whereIn('user_id', $oldPengelolaIds)->update(['user_id' => $newUser->id]);
            }

            return $newUser;
        });

        return back()->with('success', "Akun Pengelola Wisata berhasil diganti ke {$newUser->email}. Akun pengelola sebelumnya telah dinonaktifkan.");
    }

    public function activateExisting(User $user)
    {
        if (! $user->hasRole('Pengelola Wisata')) {
            return back()->with('error', 'Pengguna yang dipilih bukan akun Pengelola Wisata.');
        }

        DB::transaction(function () use ($user) {
            $oldIds = User::role('Pengelola Wisata')->where('id', '!=', $user->id)->pluck('id');

            User::where('is_pengelola_active', true)->update([
                'is_active' => false,
                'is_pengelola_active' => false,
            ]);

            if ($oldIds->isNotEmpty()) {
                User::whereIn('id', $oldIds)->update([
                    'is_active' => false,
                    'is_pengelola_active' => false,
                ]);
            }

            $user->update([
                'is_active' => true,
                'is_pengelola_active' => true,
            ]);

            if ($oldIds->isNotEmpty()) {
                Destination::whereIn('user_id', $oldIds)->update(['user_id' => $user->id]);
            }
        });

        return back()->with('success', "Akun {$user->email} diaktifkan sebagai satu-satunya Pengelola Wisata aktif.");
    }

    public function deactivate(User $user)
    {
        if (! $user->hasRole('Pengelola Wisata')) {
            return back()->with('error', 'Hanya akun Pengelola Wisata yang dapat dinonaktifkan dari menu ini.');
        }

        $user->update([
            'is_active' => false,
            'is_pengelola_active' => false,
        ]);

        return back()->with('success', "Akun pengelola {$user->email} telah dinonaktifkan.");
    }
}
