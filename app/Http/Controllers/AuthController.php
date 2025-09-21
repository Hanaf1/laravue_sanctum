<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class AuthController extends Controller
{

public function store(Request $request)
{
    $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);

    try {
        Log::info('Login attempt', ['username' => $request->username]);

        $response = Http::withHeaders([
            'umk_api_key' => env('UMK_API_KEY'),
        ])->asForm()->post('https://ws.umk.ac.id/services/auth/devlogin', [
            'username' => $request->username,
            'password' => $request->password,
        ]);

        $data = $response->json();
        Log::info('Parsed API response', $data ?? []);

        if (!$data || !isset($data['status'])) {
            return back()->withErrors(['username' => 'Tidak dapat menghubungi server.']);
        }

        if ($data['status'] === false) {
            return back()->withErrors(['username' => $data['result'] ?? 'Invalid credentials']);
        }

        if ($data['status'] === true) {
            $userData = $data['result']['data'];

            // Cari user berdasarkan nim
            $user = User::firstOrCreate(
                ['id' => $userData['iduser']], // atau pakai nim kalau schema ada
                [
                    'name' => $userData['nama'],
                    'password' => bcrypt(str()->random(16)), // dummy password
                ]
            );

            // Login ke sistem Laravel
            Auth::login($user);

            // Buat token sanctum
            $token = $user->createToken('api_token')->plainTextToken;

            // Simpan session
            $request->session()->put('api_token', $token);
            $request->session()->regenerate();

            \Log::info('Login success', [
                'id' => $user->id,
                'nim' => $userData['nim'] ?? null,
                'name' => $userData['nama'],
            ]);

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors(['username' => 'Unexpected error']);
    } catch (\Exception $e) {
        \Log::error('Login error', ['message' => $e->getMessage()]);
        return back()->withErrors(['username' => 'Terjadi kesalahan saat login.']);
    }
}



    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Inertia::location('/login'); // Redirect ke halaman login
    }
}
