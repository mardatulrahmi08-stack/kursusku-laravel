<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class PublicRegistrationController extends Controller
{
    public function showForm()
    {
        $courses = Course::orderBy('name')->get();
        return view('public.register', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name'      => 'required|string|max:255',
            'email'     => 'required|email',
            'no_hp'     => 'required|string|max:20',
            'photo'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // 1. Cari participant by email
        $participant = Participant::where('email', $request->email)->first();

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('participants', 'public');
        }

        if (!$participant) {
            // PERHATIAN: 'phone' bukan 'no_hp', 'photo' harus ada di tabel
            $participant = Participant::create([
                'name'  => $request->name,
                'email' => $request->email,
                'phone' => $request->no_hp,   // ← FIX: mapping no_hp → phone
                'photo' => $photoPath,
            ]);
        } elseif ($request->hasFile('photo')) {
            $participant->photo = $photoPath;
            $participant->save();
        }

        // 2. 1 email = 1x per course
        if (Enrollment::where('participant_id', $participant->id)
                ->where('course_id', $request->course_id)->exists()) {
            return back()->withInput()->with('error', 'Email ini sudah terdaftar pada course tersebut.');
        }

        // 3. Buat enrollment
        Enrollment::create([
            'participant_id' => $participant->id,
            'course_id'      => $request->course_id,
        ]);

        return back()->with('success', 'Pendaftaran berhasil!');
    }
}