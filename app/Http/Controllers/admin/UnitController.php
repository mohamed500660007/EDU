<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Unit;
use App\Models\Course;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $query = Unit::with('course');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status == 'active');
        }

        if ($request->ajax()) {
            $units = $query->orderBy('course_id')->orderBy('order_index')->paginate(15);
            return view('admin.units._table', compact('units'))->render();
        }

        $units = $query->orderBy('course_id')->orderBy('order_index')->paginate(15);
        $courses = Course::where('is_active', true)->get();
        
        $stats = [
            'total' => Unit::count(),
            'active' => Unit::where('is_active', true)->count(),
            'inactive' => Unit::where('is_active', false)->count(),
        ];

        return view('admin.units.index', compact('units', 'courses', 'stats'));
    }

    public function create()
    {
        $courses = Course::where('is_active', true)->get();
        return view('admin.units.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order_index' => 'required|integer',
        ]);

        Unit::create($validated);

        return redirect()->route('admin.units.index')
            ->with('success', 'تم إضافة الوحدة بنجاح');
    }

    public function edit(Unit $unit)
    {
        $courses = Course::where('is_active', true)->get();
        return view('admin.units.edit', compact('unit', 'courses'));
    }

    public function update(Request $request, Unit $unit)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order_index' => 'required|integer',
        ]);

        $unit->update($validated);

        return redirect()->route('admin.units.index')
            ->with('success', 'تم تحديث الوحدة بنجاح');
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();
        return redirect()->route('admin.units.index')
            ->with('success', 'تم حذف الوحدة بنجاح');
    }

    public function toggleStatus(Unit $unit)
    {
        $unit->update(['is_active' => !$unit->is_active]);
        return back()->with('success', 'تم تغيير حالة الوحدة بنجاح');
    }
}
