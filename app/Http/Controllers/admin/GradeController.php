<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGradeRequest;
use App\Models\Grade;
use App\Models\Stage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class GradeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // return "moa";
        $grades = Grade::with('stage')->latest()->paginate(10);
        return view('admin.grades.index', compact('grades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $stages = Stage::all();
        // dd($stages);
        return view('admin.grades.create', compact('stages'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGradeRequest $request)
    {
        // dd($request->all());
        // dd(($request->validated()));

        try {
            $data = $request->validated();

            Grade::create($data);
            Session::flash('success', '✅ تم إضافة  الصف الدراسى بنجاح!');
            return redirect()->route('admin.grades.index');

        } catch (\Exception $e) {
            Session::flash('error', '❌ حدث خطأ أثناء إضافة الصف الدراسي : ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Grade $grade)
    {
        try {

            // TODO: Check if grade has subject

            // // Check if stage has grades
            // if ($grade->grades()->count() > 0) {
            //     Session::flash('error', '⚠️ لا يمكن حذف المرحلة الدراسية لأنها تحتوي على صفوف دراسية!');
            //     return redirect()->back();
            // }
            //    dd($grade->delete());
            
            $grade->delete();
            Session::flash('success', '✅ تم حذف الصف الدراسى بنجاح!');
            return redirect()->route('admin.grades.index');

        } catch (\Exception $e) {
            Session::flash('error', '❌ حدث خطأ أثناء حذف الصف الدراسى: ' . $e->getMessage());
            return redirect()->back();
        }
    }
    /**
     * Toggle the status of the specified grade.
     */
    public function toggleStatus(Grade $grade)
    {
        $grade->update(['is_active' => !$grade->is_active]);
        
        Session::flash('success', '✅ تم تغيير حالة الصف الدراسى بنجاح!');
        return redirect()->back();
    }
}
