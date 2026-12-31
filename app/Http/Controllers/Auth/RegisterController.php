<?php

namespace App\Http\Controllers\Auth;


use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'workshop_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'workshop_name.required' => 'Nama bengkel wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $workshop = Workshop::create([
                'name' => $validated['workshop_name'],
            ]);

            return User::create([
                'workshop_id' => $workshop->id,
                'name' => $validated['workshop_name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'admin_operasional',
            ]);
        });

        return response()->json([
            'message' => 'Pendaftaran bengkel berhasil. Silakan masuk.',
            'redirect' => route('login'),
        ], 201);
    }
}