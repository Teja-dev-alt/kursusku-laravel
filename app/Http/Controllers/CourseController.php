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
        return view('courses.form', ['course' => null]);
    }

    // Menyimpan kursus baru
    public function store(StoreCourseRequest $request)
    {
        $data = $this->handleMedia($request, $request->validated());

        Course::create($data);

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    // Menampilkan detail kursus
    public function show(Course $course)
    {
        $course->loadCount('enrollments');

        return view('courses.show', compact('course'));
    }

    // Menampilkan form edit kursus
    public function edit(Course $course)
    {
        return view('courses.form', compact('course'));
    }

    // Memperbarui data kursus
    public function update(UpdateCourseRequest $request, Course $course)
    {
        $data = $this->handleMedia($request, $request->validated(), $course);

        $course->update($data);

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

    /**
     * Simpan / ganti / hapus cover, icon, dan video singkat kursus.
     * Kunci upload dibuang dari data, diganti dengan kolom path di database.
     */
    private function handleMedia(Request $request, array $data, ?Course $course = null): array
    {
        $columns = [
            'cover' => ['column' => 'cover_path', 'dir' => 'courses/covers'],
            'icon'  => ['column' => 'icon_path',  'dir' => 'courses/icons'],
            'video' => ['column' => 'video_path', 'dir' => 'courses/videos'],
        ];

        foreach ($columns as $input => $meta) {
            unset($data[$input], $data['remove_'.$input]);

            if ($request->hasFile($input)) {
                // Diganti: file lama dibuang, file baru disimpan
                $course?->deleteMediaFile($meta['column']);
                $data[$meta['column']] = $request->file($input)->store($meta['dir'], 'public');
            } elseif ($course && $request->boolean('remove_'.$input)) {
                // Dihapus: kembali ke gambar bawaan / tanpa video
                $course->deleteMediaFile($meta['column']);
                $data[$meta['column']] = null;
            }
        }

        return $data;
    }
}
