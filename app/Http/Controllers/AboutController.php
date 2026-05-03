<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutController extends Controller
{
    /**
     * Menampilkan halaman About Me.
     */
    public function index(): View
    {
        // Anda juga bisa mengirim data dinamis ke view dari sini
        $data = [
            'name' => 'Nama Anda',
            'role' => 'Fullstack Developer',
            'email' => 'halo@emailanda.com'
        ];

        return view('about.index', compact('data'));
    }

    public function store(Request $request)
{
    // Simpan foto ke folder storage/app/public/profiles
    $path = $request->file('photo')->store('profiles', 'public');

    // Simpan $path ke database (hasilnya: profiles/namafile.jpg)
    User::create([
        'photo' => $path
    ]);
}
}