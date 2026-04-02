@extends('layouts.admin')
@section('title', 'إضافة سؤال')
@section('page-title', 'إضافة سؤال جديد')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.questions.index') }}">الأسئلة</a></li><li class="breadcrumb-item active">إضافة</li>@endsection
@section('content')
<div class="row"><div class="col-md-8">
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-plus-circle"></i> بيانات السؤال</h3></div>
        <form action="{{ route('admin.questions.store') }}" method="POST">@csrf
            <div class="card-body">
                <div class="form-group"><label for="exam_id">الامتحان <span class="text-danger">*</span></label><select class="form-control custom-select" id="exam_id" name="exam_id" required><option value="">اختر الامتحان...</option><option value="1">الكيمياء - اختبار شهري</option><option value="2">الرياضيات - الوحدة الأولى</option></select></div>
                <div class="form-group"><label for="question_text">نص السؤال <span class="text-danger">*</span></label><textarea class="form-control" id="question_text" name="question_text" rows="3" placeholder="اكتب نص السؤال هنا..." required></textarea></div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="question_type">نوع السؤال <span class="text-danger">*</span></label><select class="form-control custom-select" id="question_type" name="question_type" required><option value="multiple_choice">اختيار من متعدد</option><option value="true_false">صح/خطأ</option><option value="essay">مقالي</option></select></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="points">الدرجة</label><input type="number" class="form-control" id="points" name="points" value="10" min="1"></div></div>
                </div>
                <div class="form-group"><label for="correct_answer">الإجابة الصحيحة</label><input type="text" class="form-control" id="correct_answer" name="correct_answer" placeholder="الإجابة الصحيحة"></div>
                <div class="form-group"><label for="explanation">الشرح</label><textarea class="form-control" id="explanation" name="explanation" rows="2" placeholder="شرح الإجابة (اختياري)"></textarea></div>
                <div class="form-group"><label for="order_index">الترتيب</label><input type="number" class="form-control" id="order_index" name="order_index" value="0" min="0"></div>
            </div>
            <div class="card-footer"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ السؤال</button><a href="{{ route('admin.questions.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> إلغاء</a></div>
        </form>
    </div>
</div></div>
@endsection
