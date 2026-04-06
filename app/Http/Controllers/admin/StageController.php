<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStageRequest;
use App\Http\Requests\UpdateStageRequest;
use App\Models\Stage;
use Illuminate\Support\Facades\Session;

class StageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $query = Stage::withCount('grades');

        // Stats
        $stats = [
            'total' => Stage::count(),
            'active' => Stage::where('is_active', true)->count(),
            'inactive' => Stage::where('is_active', false)->count(),
        ];

        // Filters
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status == 'active');
        }

        $stages = $query->latest()->paginate(10)->withQueryString();
        
        if ($request->ajax()) {
            return view('admin.stages._table', compact('stages'))->render();
        }

        return view('admin.stages.index', compact('stages', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.stages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStageRequest $request)
    {
        try {
            $data = $request->validated();
            
            Stage::create($data);
            
            Session::flash('success', '✅ تم إضافة المرحلة الدراسية بنجاح!');
            return redirect()->route('admin.stages.index');
            
        } catch (\Exception $e) {
            Session::flash('error', '❌ حدث خطأ أثناء إضافة المرحلة الدراسية: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Stage $stage)
    {
        $stage->load('grades');
        return view('admin.stages.show', compact('stage'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Stage $stage)
    {
        return view('admin.stages.edit', compact('stage'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStageRequest $request, Stage $stage)
    {
        try {
            $data = $request->validated();
        
            $stage->update($data);
            
            Session::flash('success', '✅ تم تحديث المرحلة الدراسية بنجاح!');
            return redirect()->route('admin.stages.index');
        } catch (\Exception $e) {
            Session::flash('error', '❌ حدث خطأ أثناء تحديث المرحلة الدراسية: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Stage $stage)
    {
        try {
            // Check if stage has grades
            if ($stage->grades()->count() > 0) {
                Session::flash('error', '⚠️ لا يمكن حذف المرحلة الدراسية لأنها تحتوي على صفوف دراسية!');
                return redirect()->back();
            }
            
            $stage->delete();
            
            Session::flash('success', '✅ تم حذف المرحلة الدراسية بنجاح!');
            return redirect()->route('admin.stages.index');
            
        } catch (\Exception $e) {
            Session::flash('error', '❌ حدث خطأ أثناء حذف المرحلة الدراسية: ' . $e->getMessage());
            return redirect()->back();
        }
    }
    /**
     * Toggle the status of the specified stage.
     */
    public function toggleStatus(Stage $stage)
    {
        $stage->update(['is_active' => !$stage->is_active]);
        
        Session::flash('success', '✅ تم تغيير حالة المرحلة الدراسية بنجاح!');
        return redirect()->back();
    }
}
