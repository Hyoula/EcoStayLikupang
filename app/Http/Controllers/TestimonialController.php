<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        Testimonial::create([
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
            'is_active' => false, // Testimoni baru secara default tidak aktif
        ]);

        return redirect()->back()->with('success', 'Pesan Anda telah dikirim.');
    }


    public function index()
    {
        $testimonials = Testimonial::all();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function update(Request $request, $id)
    {
        $testimonial = Testimonial::find($id);
        $testimonial->is_active = $request->has('is_active');
        $testimonial->save();

        return redirect()->back()->with('success', 'Testimoni telah diperbarui.');
    }

    public function destroy($id)
    {
        $testimonial = Testimonial::find($id);
        $testimonial->delete();

        return redirect()->back()->with('success', 'Testimoni telah dihapus.');
    }
}
