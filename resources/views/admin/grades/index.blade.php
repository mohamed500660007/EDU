@extends('layouts.admin')
@section('title', 'الصفوف الدراسية')
@section('page-title', 'الصفوف الدراسية')
@section('breadcrumb')
    <li class="breadcrumb-item">الهيكل الدراسي</li>
    <li class="breadcrumb-item active">الصفوف</li>
@endsection
@section('content')
<div class="row mb-3">
    <div class="col-12">
        <a href="{{ route('admin.grades.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> إضافة صف جديد</a>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-layer-group"></i> قائمة الصفوف الدراسية</h3>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped">
            <thead><tr><th>#</th><th>الصف</th><th>المرحلة</th><th>الرمز</th><th>عدد المواد</th><th>الترتيب</th><th>الحالة</th><th>الإجراءات</th></tr></thead>
            <tbody>
                <tr><td>1</td><td><strong>الصف الأول</strong></td><td><span class="badge badge-primary">ابتدائي</span></td><td><code>grade-1-primary</code></td><td><span class="badge badge-info">5</span></td><td>1</td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="{{ route('admin.grades.edit', 1) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>2</td><td><strong>الصف الثاني</strong></td><td><span class="badge badge-primary">ابتدائي</span></td><td><code>grade-2-primary</code></td><td><span class="badge badge-info">5</span></td><td>2</td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="{{ route('admin.grades.edit', 2) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>3</td><td><strong>الصف الأول</strong></td><td><span class="badge badge-success">إعدادي</span></td><td><code>grade-1-middle</code></td><td><span class="badge badge-info">7</span></td><td>1</td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="{{ route('admin.grades.edit', 3) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>4</td><td><strong>الصف الأول</strong></td><td><span class="badge badge-warning">ثانوي</span></td><td><code>grade-1-secondary</code></td><td><span class="badge badge-info">8</span></td><td>1</td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="{{ route('admin.grades.edit', 4) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
