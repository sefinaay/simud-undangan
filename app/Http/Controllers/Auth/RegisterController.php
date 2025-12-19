<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        try {
            Log::info('=== REGISTER REQUEST START ===');
            Log::info('Register Data:', $request->all());

            // Validasi input
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'nim' => 'required|string|max:50|unique:users,nim',
                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:255',
                    'unique:users,email',
                    'regex:/@student\.ub\.ac\.id$/'
                ],
                'password' => 'required|string|min:8|confirmed',
            ], [
                'name.required' => 'Nama lengkap wajib diisi',
                'nim.required' => 'NIM wajib diisi',
                'nim.unique' => 'NIM sudah terdaftar',
                'email.required' => 'Email wajib diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah terdaftar',
                'email.regex' => 'Email harus menggunakan domain @student.ub.ac.id',
                'password.required' => 'Password wajib diisi',
                'password.min' => 'Password minimal 8 karakter',
                'password.confirmed' => 'Konfirmasi password tidak cocok',
            ]);

            if ($validator->fails()) {
                Log::error('Validation failed:', ['errors' => $validator->errors()]);
                return back()
                    ->withErrors($validator)
                    ->withInput();
            }

            // Buat user baru
            $user = User::create([
                'name' => $request->name,
                'nim' => $request->nim,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            Log::info('User created successfully:', ['id' => $user->id, 'email' => $user->email]);
            Log::info('=== REGISTER REQUEST END SUCCESS ===');

            // Redirect ke login dengan pesan sukses
            return redirect()
                ->route('login')
                ->with('success', '✅ Registrasi berhasil! Silakan login dengan akun Anda.');

        } catch (\Exception $e) {
            Log::error('=== REGISTER REQUEST END ERROR ===');
            Log::error('Registration error:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return back()
                ->with('error', '❌ Terjadi kesalahan saat registrasi: ' . $e->getMessage())
                ->withInput();
        }
    }
}