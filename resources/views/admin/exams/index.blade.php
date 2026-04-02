@extends('layouts.admin')
@section('title', 'إدارة الامتحانات')
@section('page-title', 'إدارة الامتحانات')
@section('breadcrumb')<li class="breadcrumb-item">نظام الامتحانات</li><li class="breadcrumb-item active">الامتحانات</li>@endsection
@section('content')
<div class="row mb-3"><div class="col-12"><a href="{{ route('admin.exams.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> إنشاء امتحان جديد</a></div></div>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-clipboard-list"></i> قائمة الامتحانات</h3>
        <div class="card-tools"><div class="input-group input-group-sm" style="width: 250px;"><input type="text" class="form-control" placeholder="بحث..."><div class="input-group-append"><button class="btn btn-default"><i class="fas fa-search"></i></button></div></div></div>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped">
            <thead><tr><th>#</th><th>الامتحان</th><th>الكورس</th><th>النوع</th><th>المدة</th><th>الأسئلة</th><th>الدرجة</th><th>الحالة</th><th>الإجراءات</th></tr></thead>
            <tbody>
                <tr><td>1</td><td><strong>الكيمياء - اختبار شهري</strong></td><td>الكيمياء - تكثيف</td><td><span class="badge badge-info"><i class="fas fa-robot"></i> AI</span></td><td>30 دقيقة</td><td>20</td><td>100</td><td><span class="badge badge-success">منشور</span></td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a><a href="{{ route('admin.exams.edit', 1) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>2</td><td><strong>الرياضيات - الوحدة الأولى</strong></td><td>الرياضيات - المراجعة</td><td><span class="badge badge-secondary">يدوي</span></td><td>45 دقيقة</td><td>15</td><td>75</td><td><span class="badge badge-success">منشور</span></td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a><a href="{{ route('admin.exams.edit', 2) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>3</td><td><strong>الفيزياء - اختبار تجريبي</strong></td><td>الفيزياء - الأساسيات</td><td><span class="badge badge-secondary">يدوي</span></td><td>60 دقيقة</td><td>25</td><td>100</td><td><span class="badge badge-warning">مسودة</span></td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a><a href="{{ route('admin.exams.edit', 3) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>4</td><td><strong>اللغة الإنجليزية - نهائي</strong></td><td>الإنجليزية - أساسي</td><td><span class="badge badge-info"><i class="fas fa-robot"></i> AI</span></td><td>90 دقيقة</td><td>30</td><td>150</td><td><span class="badge badge-danger">مغلق</span></td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a><a href="{{ route('admin.exams.edit', 4) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
