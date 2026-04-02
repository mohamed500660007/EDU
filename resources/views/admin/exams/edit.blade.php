@extends('layouts.admin')
@section('title', 'تعديل الامتحان')
@section('page-title', 'تعديل الامتحان')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.exams.index') }}">الامتحانات</a></li><li class="breadcrumb-item active">تعديل</li>@endsection
@section('content')
<div class="row"><div class="col-md-8">
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-edit"></i> تعديل الامتحان</h3></div>
        <form action="#" method="POST">@csrf @method('PUT')
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="course_id">الكورس</label><select class="form-control custom-select" id="course_id" name="course_id" required><option value="3" selected>الكيمياء - تكثيف</option></select></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="type">النوع</label><select class="form-control custom-select" id="type" name="type"><option value="manual">يدوي</option><option value="ai_generated" selected>AI</option></select></div></div>
                </div>
                <div class="form-group"><label for="title">العنوان</label><input type="text" class="form-control" id="title" name="title" value="الكيمياء - اختبار شهري" required></div>
                <div class="form-group"><label for="description">الوصف</label><textarea class="form-control" id="description" name="description" rows="3">اختبار شهري على الوحدة الأولى والثانية</textarea></div>
                <div class="row">
                    <div class="col-md-3"><div class="form-group"><label for="duration_minutes">المدة (دقيقة)</label><input type="number" class="form-control" id="duration_minutes" name="duration_minutes" value="30"></div></div>
                    <div class="col-md-3"><div class="form-group"><label for="total_marks">الدرجة الكلية</label><input type="number" class="form-control" id="total_marks" name="total_marks" value="100"></div></div>
                    <div class="col-md-3"><div class="form-group"><label for="passing_marks">درجة النجاح</label><input type="number" class="form-control" id="passing_marks" name="passing_marks" value="50"></div></div>
                    <div class="col-md-3"><div class="form-group"><label for="status">الحالة</label><select class="form-control custom-select" id="status" name="status"><option value="draft">مسودة</option><option value="published" selected>منشور</option><option value="closed">مغلق</option></select></div></div>
                </div>
            </div>
            <div class="card-footer"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التغييرات</button><a href="{{ route('admin.exams.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> إلغاء</a></div>
        </form>
    </div>
</div></div>
@endsection
