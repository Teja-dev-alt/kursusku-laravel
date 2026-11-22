<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // Menampilkan daftar kursus dengan search, filter, dan pagination
    public function index(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));
        $status = $request->query('status', '');

        $query = Course::query();

        // Pencarian berdasarkan kode atau nama kursus
        if ($keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('code', 'like', "%{$keyword}%")
                    ->orWhere('name', 'like', "%{$keyword}%");
            });
        }

        // Filter berdasarkan status
        if (in_array($status, ['open', 'closed', 'draft'], true)) {
            $query->where('status', $status);
        }

        // Pagination maksimal 10 data per halaman
        $courses = $query->latest()
            ->paginate(10)
            ->withQueryString();

        // Statistik seluruh kursus
        $totalCourses = Course::count();
        $totalOpen = Course::where('status', 'open')->count();
        $totalDraft = Course::where('status', 'draft')->count();
        $totalClosed = Course::where('status', 'closed')->count();

        return view('courses.index', compact(
            'courses',
            'keyword',
            'status',
            'totalCourses',
            'totalOpen',
            'totalDraft',
            'totalClosed'
        ));
    }

    // Menampilkan form tambah kursus
    public function create()
    {
        return view('courses.create');
    }

    // Menyimpan kursus baru
    public function store(StoreCourseRequest $request)
    {
        Course::create($request->validated());

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    // Menampilkan detail kursus
    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    // Menampilkan form edit kursus
    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    // Memperbarui data kursus
    public function update(UpdateCourseRequest $request, Course $course)
    {
        $course->update($request->validated());

        return to_route('courses.show', $course)
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    // Menghapus kursus
    public function destroy(Course $course)
    {
        $course->delete();

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }
}