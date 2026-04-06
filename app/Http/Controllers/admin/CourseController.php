<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;

use App\Models\Course;
use App\Models\Subject;
use App\Models\Stage;
use App\Models\User;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with(['subject.grade']);

        // Search by name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by Type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by Status
        if ($request->filled('status')) {
            $status = $request->status == 'active' ? 1 : 0;
            $query->where('is_active', $status);
        }

        $stats = [
            'total' => Course::count(),
            'active' => Course::where('is_active', true)->count(),
            'inactive' => Course::where('is_active', false)->count(),
        ];

        $courses = $query->latest()->paginate(10)->withQueryString();
        
        if ($request->ajax()) {
            return view('admin.courses._table', compact('courses'))->render();
        }

        return view('admin.courses.index', compact('courses', 'stats'));
    }

    public function create()
    {
        $stages = Stage::where('is_active', true)->get();
        $teachers = User::where('role', 'teacher')->where('is_active', true)->get();
        return view('admin.courses.create', compact('stages', 'teachers'));
    }

    public function store(StoreCourseRequest $request)
    {
        try {
            $validated = $request->validated();
            $validated['slug'] = Str::slug($request->name);
            
            if ($request->hasFile('thumbnail')) {
                $path = $request->file('thumbnail')->store('courses/thumbnails', 'public');
                $validated['thumbnail'] = $path;
            }

            Course::create($validated);

            return redirect()->route('admin.courses.index')
                ->with('success', '✅ تم إضافة الدورة بنجاح!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', '❌ حدث خطأ أثناء إضافة الدورة: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit(Course $course)
    {
        $stages = Stage::where('is_active', true)->get();
        return view('admin.courses.edit', compact('course', 'stages'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        try {
            $validated = $request->validated();
            $validated['slug'] = Str::slug($request->name);

            if ($request->hasFile('thumbnail')) {
                $path = $request->file('thumbnail')->store('courses/thumbnails', 'public');
                $validated['thumbnail'] = $path;
            }

            $course->update($validated);

            return redirect()->route('admin.courses.index')
                ->with('success', '✅ تم تحديث الدورة بنجاح!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', '❌ حدث خطأ أثناء تحديث الدورة: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(Course $course)
    {
        try {
            $course->delete();
            return redirect()->route('admin.courses.index')
                ->with('success', '✅ تم حذف الدورة بنجاح!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', '❌ حدث خطأ أثناء حذف الدورة: ' . $e->getMessage());
        }
    }

    public function toggleStatus(Course $course)
    {
        try {
            $course->update(['is_active' => !$course->is_active]);
            return back()->with('success', '✅ تم تغيير حالة الدورة بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', '❌ حدث خطأ أثناء تغيير حالة الدورة: ' . $e->getMessage());
        }
    }
}
