<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'pesan' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'foto' => 'required|string',
        ]);

        Testimonial::create($validated);

        return back()->with('success', 'Testimoni berhasil dikirim!');
    }
}
