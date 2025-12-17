<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testimonial; // tambahkan ini

class HomeController extends Controller
{
    public function index()
    {
        // ambil semua testimoni terbaru
        $testimonials = Testimonial::latest()->get();

        // kirim ke home.blade.php
        return view('home', compact('testimonials'));
    }

    public function layanan()
    {
        return view('layanan');
    }

    public function pesan()
    {
        return view('pesan');
    }

    public function harga()
    {
        return view('harga');
    }
}
