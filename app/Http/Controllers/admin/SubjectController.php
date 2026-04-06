<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Subject;
use App\Models\Grade;
use App\Models\Stage;
use App\Http\Requests\StoreSubjectRequest;
use App\Http\Requests\UpdateSubjectRequest;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Subject::with('grade.stage')->withCount('courses');

        // Stats
        $stats = [
            'total' => Subject::count(),
            'active' => Subject::where('is_active', true)->count(),
            'inactive' => Subject::where('is_active', false)->count(),
        ];

        // Filters
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('grade_id')) {
            $query->where('grade_id', $request->grade_id);
        }

        if ($request->filled('stage_id')) {
            $query->whereHas('grade', function($q) use ($request) {
                $q->where('stage_id', $request->stage_id);
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status == 'active');
        }

        $subjects = $query->latest()->paginate(10)->withQueryString();
        $stages = Stage::where('is_active', true)->get();
        
        // Load grades filtered by stage if stage_id is present
        $gradesQuery = Grade::where('is_active', true);
        if ($request->filled('stage_id')) {
            $gradesQuery->where('stage_id', $request->stage_id);
        }
        $grades = $gradesQuery->get();
        
        if ($request->ajax()) {
            return view('admin.subjects._table', compact('subjects'))->render();
        }

        return view('admin.subjects.index', compact('subjects', 'stats', 'grades', 'stages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $stages = Stage::where('is_active', true)->get();
        return view('admin.subjects.create', compact('stages'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSubjectRequest $request)
    {
        Subject::create($request->validated());

        return redirect()->route('admin.subjects.index')
            ->with('success', 'تم إضافة المادة بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(Subject $subject)
    {
        return view('admin.subjects.show', compact('subject'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subject $subject)
    {
        $stages = Stage::where('is_active', true)->get();
        $grades = Grade::where('stage_id', $subject->grade->stage_id)->get();
        return view('admin.subjects.edit', compact('subject', 'stages', 'grades'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSubjectRequest $request, Subject $subject)
    {
        $subject->update($request->validated());

        return redirect()->route('admin.subjects.index')
            ->with('success', 'تم تحديث المادة بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect()->route('admin.subjects.index')
            ->with('success', 'تم حذف المادة بنجاح');
    }

    /**
     * Toggle the status of the specified subject.
     */
    public function toggleStatus(Subject $subject)
    {
        $subject->update(['is_active' => !$subject->is_active]);
        
        return redirect()->back()
            ->with('success', 'تم تغيير حالة المادة بنجاح');
    }

    /**
     * Get grades by stage ID for AJAX requests.
     */
    public function getGradesByStage(Stage $stage)
    {
        return response()->json($stage->grades()->where('is_active', true)->get(['id', 'name']));
    }
}
