<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    // Show courses
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $courses = Course::all();
        } else {
            $courses = $user->courses;
        }

        return view('courses.index', compact('courses'));
    }

    // Show create course form
    public function create()
    {
        return view('courses.create');
    }

    // Store a new course
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration' => ['nullable', 'string', 'max:255'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Auth::user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    // Show one course
    public function show(Course $course)
    {
        $this->checkCourseAccess($course);

        return view('courses.show', compact('course'));
    }

    // Show edit form
    public function edit(Course $course)
    {
        $this->checkCourseAccess($course);

        return view('courses.edit', compact('course'));
    }

    // Update course
    public function update(Request $request, Course $course)
    {
        $this->checkCourseAccess($course);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration' => ['nullable', 'string', 'max:255'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $course->update($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    // Delete course
    public function destroy(Course $course)
    {
        $this->checkCourseAccess($course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    // Check whether user owns course or is admin
    private function checkCourseAccess(Course $course)
    {
        $user = Auth::user();

        if ($user->role !== 'admin' && $course->user_id !== $user->id) {
            abort(403, 'You are not allowed to manage this course.');
        }
    }
}