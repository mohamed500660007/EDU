@extends('layouts.admin')
@section('title', 'تعديل السؤال')
@section('page-title', 'تعديل السؤال')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.questions.index') }}">الأسئلة</a></li><li class="breadcrumb-item active">تعديل</li>@endsection
@section('content')
<div class="row"><div class="col-md-8">
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-edit"></i> تعديل السؤال</h3></div>
        <form action="#" method="POST">@csrf @method('PUT')
            <div class="card-body">
                <div class="form-group"><label for="exam_id">الامتحان</label><select class="form-control custom-select" id="exam_id" name="exam_id" required><option value="2" selected>الرياضيات - الوحدة الأولى</option></select></div>
                <div class="form-group"><label for="question_text">نص السؤال</label><textarea class="form-control" id="question_text" name="question_text" rows="3" required>ما هو حل المعادلة 2س + 4 = 10؟</textarea></div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="question_type">النوع</label><select class="form-control custom-select" id="question_type" name="question_type"><option value="multiple_choice" selected>اختيار من متعدد</option><option value="true_false">صح/خطأ</option><option value="essay">مقالي</option></select></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="points">الدرجة</label><input type="number" class="form-control" id="points" name="points" value="5" min="1"></div></div>
                </div>
                <div class="form-group"><label for="correct_answer">الإجابة الصحيحة</label><input type="text" class="form-control" id="correct_answer" name="correct_answer" value="س = 3"></div>
                <div class="form-group"><label for="explanation">الشرح</label><textarea class="form-control" id="explanation" name="explanation" rows="2">2س + 4 = 10 → 2س = 6 → س = 3</textarea></div>
            </div>
            <div class="card-footer"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التغييرات</button><a href="{{ route('admin.questions.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> إلغاء</a></div>
        </form>
    </div>
</div></div>
@endsection
