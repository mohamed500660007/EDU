@extends('layouts.admin')
@section('title', 'المواد الدراسية')
@section('page-title', 'المواد الدراسية')
@section('breadcrumb')
    <li class="breadcrumb-item">الهيكل الدراسي</li>
    <li class="breadcrumb-item active">المواد</li>
@endsection
@section('content')
<div class="row mb-3"><div class="col-12"><a href="{{ route('admin.subjects.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> إضافة مادة جديدة</a></div></div>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-book"></i> قائمة المواد الدراسية</h3></div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped">
            <thead><tr><th>#</th><th>المادة</th><th>الصف</th><th>المرحلة</th><th>عدد الكورسات</th><th>الحالة</th><th>الإجراءات</th></tr></thead>
            <tbody>
                <tr><td>1</td><td><i class="fas fa-calculator text-primary"></i> <strong>الرياضيات</strong></td><td>الأول الثانوي</td><td><span class="badge badge-warning">ثانوي</span></td><td><span class="badge badge-info">3</span></td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="{{ route('admin.subjects.edit', 1) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>2</td><td><i class="fas fa-atom text-success"></i> <strong>الفيزياء</strong></td><td>الثاني الثانوي</td><td><span class="badge badge-warning">ثانوي</span></td><td><span class="badge badge-info">2</span></td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="{{ route('admin.subjects.edit', 2) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>3</td><td><i class="fas fa-flask text-danger"></i> <strong>الكيمياء</strong></td><td>الثاني الثانوي</td><td><span class="badge badge-warning">ثانوي</span></td><td><span class="badge badge-info">2</span></td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="{{ route('admin.subjects.edit', 3) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>4</td><td><i class="fas fa-language text-info"></i> <strong>اللغة العربية</strong></td><td>الأول الإعدادي</td><td><span class="badge badge-success">إعدادي</span></td><td><span class="badge badge-info">1</span></td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="{{ route('admin.subjects.edit', 4) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
