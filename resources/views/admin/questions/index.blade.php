@extends('layouts.admin')
@section('title', 'بنك الأسئلة')
@section('page-title', 'بنك الأسئلة')
@section('breadcrumb')<li class="breadcrumb-item">نظام الامتحانات</li><li class="breadcrumb-item active">الأسئلة</li>@endsection
@section('content')
<div class="row mb-3"><div class="col-12"><a href="{{ route('admin.questions.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> إضافة سؤال جديد</a></div></div>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-question-circle"></i> قائمة الأسئلة</h3></div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped">
            <thead><tr><th>#</th><th>السؤال</th><th>الامتحان</th><th>النوع</th><th>الدرجة</th><th>الحالة</th><th>الإجراءات</th></tr></thead>
            <tbody>
                <tr><td>1</td><td><strong>ما هو حل المعادلة 2س + 4 = 10؟</strong></td><td>الرياضيات - الوحدة الأولى</td><td><span class="badge badge-primary">اختيار من متعدد</span></td><td>5</td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="{{ route('admin.questions.edit', 1) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>2</td><td><strong>الماء يتكون من عنصري الهيدروجين والأكسجين</strong></td><td>الكيمياء - اختبار شهري</td><td><span class="badge badge-success">صح/خطأ</span></td><td>3</td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="{{ route('admin.questions.edit', 2) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>3</td><td><strong>اشرح قانون نيوتن الثاني للحركة</strong></td><td>الفيزياء - اختبار تجريبي</td><td><span class="badge badge-warning">مقالي</span></td><td>10</td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="{{ route('admin.questions.edit', 3) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
