<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Lesson;
use App\Models\Unit;

class LessonController extends Controller
{
    public function index(Request $request)
    {
        $query = Lesson::with('unit.course');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('unit_id')) {
            $query->where('unit_id', $request->unit_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status == 'active');
        }

        if ($request->ajax()) {
            $lessons = $query->orderBy('unit_id')->orderBy('order_index')->paginate(20);
            return view('admin.lessons._table', compact('lessons'))->render();
        }

        $lessons = $query->orderBy('unit_id')->orderBy('order_index')->paginate(20);
        $units = Unit::with('course')->get();

        $stats = [
            'total' => Lesson::count(),
            'active' => Lesson::where('is_active', true)->count(),
            'inactive' => Lesson::where('is_active', false)->count(),
        ];

        return view('admin.lessons.index', compact('lessons', 'units', 'stats'));
    }

    public function create()
    {
        $units = Unit::with('course')->where('is_active', true)->get();
        return view('admin.lessons.create', compact('units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'unit_id' => 'required|exists:units,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_url' => 'nullable|url|max:500',
            'video_duration' => 'nullable|string|max:10',
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240',
            'order_index' => 'required|integer',
            'is_free' => 'boolean',
        ]);

        if ($request->hasFile('pdf_file')) {
            $path = $request->file('pdf_file')->store('lessons/pdfs', 'public');
            $validated['pdf_file'] = $path;
        }

        Lesson::create($validated);

        return redirect()->route('admin.lessons.index')
            ->with('success', 'تم إضافة الدرس بنجاح');
    }

    public function edit(Lesson $lesson)
    {
        $units = Unit::with('course')->where('is_active', true)->get();
        return view('admin.lessons.edit', compact('lesson', 'units'));
    }

    public function update(Request $request, Lesson $lesson)
    {
        $validated = $request->validate([
            'unit_id' => 'required|exists:units,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_url' => 'nullable|url|max:500',
            'video_duration' => 'nullable|string|max:10',
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240',
            'order_index' => 'required|integer',
            'is_free' => 'boolean',
        ]);

        if ($request->hasFile('pdf_file')) {
            $path = $request->file('pdf_file')->store('lessons/pdfs', 'public');
            $validated['pdf_file'] = $path;
        }

        $lesson->update($validated);

        return redirect()->route('admin.lessons.index')
            ->with('success', 'تم تحديث الدرس بنجاح');
    }

    public function destroy(Lesson $lesson)
    {
        $lesson->delete();
        return redirect()->route('admin.lessons.index')
            ->with('success', 'تم حذف الدرس بنجاح');
    }

    public function toggleStatus(Lesson $lesson)
    {
        $lesson->update(['is_active' => !$lesson->is_active]);
        return back()->with('success', 'تم تغيير حالة الدرس بنجاح');
    }
}
