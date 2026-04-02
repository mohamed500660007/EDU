@extends('layouts.admin')
@section('title', 'إنشاء امتحان')
@section('page-title', 'إنشاء امتحان جديد')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.exams.index') }}">الامتحانات</a></li><li class="breadcrumb-item active">إنشاء</li>@endsection
@section('content')
<div class="row"><div class="col-md-8">
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-plus-circle"></i> بيانات الامتحان</h3></div>
        <form action="{{ route('admin.exams.store') }}" method="POST">@csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="course_id">الكورس <span class="text-danger">*</span></label><select class="form-control custom-select" id="course_id" name="course_id" required><option value="">اختر الكورس...</option><option value="1">الرياضيات - المراجعة الشاملة</option><option value="2">الفيزياء - الأساسيات</option><option value="3">الكيمياء - تكثيف</option></select></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="type">نوع الامتحان <span class="text-danger">*</span></label><select class="form-control custom-select" id="type" name="type" required><option value="manual">يدوي</option><option value="ai_generated">توليد بواسطة AI</option></select></div></div>
                </div>
                <div class="form-group"><label for="title">عنوان الامتحان <span class="text-danger">*</span></label><input type="text" class="form-control" id="title" name="title" placeholder="مثال: اختبار الوحدة الأولى" required></div>
                <div class="form-group"><label for="description">الوصف</label><textarea class="form-control" id="description" name="description" rows="3" placeholder="وصف الامتحان..."></textarea></div>
                <div class="row">
                    <div class="col-md-3"><div class="form-group"><label for="duration_minutes">المدة (دقيقة)</label><input type="number" class="form-control" id="duration_minutes" name="duration_minutes" value="30" min="5"></div></div>
                    <div class="col-md-3"><div class="form-group"><label for="total_marks">الدرجة الكلية</label><input type="number" class="form-control" id="total_marks" name="total_marks" value="100" min="1"></div></div>
                    <div class="col-md-3"><div class="form-group"><label for="passing_marks">درجة النجاح</label><input type="number" class="form-control" id="passing_marks" name="passing_marks" value="50" min="1"></div></div>
                    <div class="col-md-3"><div class="form-group"><label for="status">الحالة</label><select class="form-control custom-select" id="status" name="status"><option value="draft">مسودة</option><option value="published">منشور</option></select></div></div>
                </div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="starts_at">تاريخ البدء</label><input type="datetime-local" class="form-control" id="starts_at" name="starts_at"></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="ends_at">تاريخ الانتهاء</label><input type="datetime-local" class="form-control" id="ends_at" name="ends_at"></div></div>
                </div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="allow_multiple_attempts" name="allow_multiple_attempts"><label class="custom-control-label" for="allow_multiple_attempts">السماح بمحاولات متعددة</label></div></div></div>
                    <div class="col-md-6"><div class="form-group"><div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="show_results_immediately" name="show_results_immediately" checked><label class="custom-control-label" for="show_results_immediately">إظهار النتيجة فوراً</label></div></div></div>
                </div>
            </div>
            <div class="card-footer"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ الامتحان</button><a href="{{ route('admin.exams.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> إلغاء</a></div>
        </form>
    </div>
</div>
<div class="col-md-4">
    <div class="card bg-gradient-info text-white">
        <div class="card-body">
            <h5><i class="fas fa-robot"></i> توليد بواسطة AI</h5>
            <p>عند اختيار "توليد بواسطة AI"، سيقوم النظام بإنشاء أسئلة تلقائياً بناءً على محتوى الكورس.</p>
            <hr style="border-color: rgba(255,255,255,0.3);">
            <h5><i class="fas fa-hand-paper"></i> يدوي</h5>
            <p>يمكنك إضافة الأسئلة يدوياً بعد إنشاء الامتحان من صفحة بنك الأسئلة.</p>
        </div>
    </div>
</div></div>
@endsection
