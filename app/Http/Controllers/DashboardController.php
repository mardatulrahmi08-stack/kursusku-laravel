<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;

class DashboardController extends Controller
{
    public function index()
    {
        $user = DB::table('users')->where('id', session('user_id'))->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $totalCourse = Course::count();
        $courseOpen = Course::where('status', 'open')->count();
        $totalParticipant = Participant::count();
        $totalEnrollment = Enrollment::count();

        return view('dashboard.index', compact(
            'user',
            'totalCourse',
            'courseOpen',
            'totalParticipant',
            'totalEnrollment'
        ));
    }

    public function course()
    {
        $user = DB::table('users')->where('id', session('user_id'))->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // ✅ WAJIB: Ambil data courses
        $courses = Course::orderBy('id', 'asc')->get();

        return view('dashboard.course', compact('user', 'courses'));
    }

    public function participant()
    {
        $user = DB::table('users')->where('id', session('user_id'))->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $participants = Participant::orderBy('id', 'asc')->get();

        return view('dashboard.participant', compact('user', 'participants'));
    }

    public function enrollment()
    {
        $user = DB::table('users')->where('id', session('user_id'))->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $enrollments = Enrollment::with(['course', 'participant'])->get();

        return view('dashboard.enrollment', compact('user', 'enrollments'));
    }

    public function akunStaff()
    {
        $user = DB::table('users')->where('id', session('user_id'))->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        return view('dashboard.akun-staff', compact('user'));
    }
}