<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $courses = $query->latest()->paginate(10)->withQueryString();

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'       => 'required|unique:courses,code',
            'name'       => 'required|string|max:255',
            'price'      => 'required|numeric|min:0',
            'quota'      => 'required|integer|min:1',
            'start_date' => 'required|date',
            'status'     => 'required|in:open,closed,draft',
        ]);

        Course::create($request->all());

        return redirect()->route('courses.index')->with('success', 'Course berhasil ditambahkan.');
    }

    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $request->validate([
            'code'       => 'required|unique:courses,code,' . $course->id,
            'name'       => 'required|string|max:255',
            'price'      => 'required|numeric|min:0',
            'quota'      => 'required|integer|min:1',
            'start_date' => 'required|date',
            'status'     => 'required|in:open,closed,draft',
        ]);

        $course->update($request->all());

        return redirect()->route('courses.index')->with('success', 'Course berhasil diperbarui.');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course berhasil dihapus.');
    }
}