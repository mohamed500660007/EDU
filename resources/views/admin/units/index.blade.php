@extends('layouts.admin')
@section('title', 'إدارة الوحدات')
@section('page-title', 'إدارة الوحدات')
@section('breadcrumb')<li class="breadcrumb-item">المحتوى التعليمي</li><li class="breadcrumb-item active">الوحدات</li>@endsection
@section('content')
<div class="row mb-3"><div class="col-12"><a href="{{ route('admin.units.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> إضافة وحدة جديدة</a></div></div>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-cubes"></i> قائمة الوحدات</h3></div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped">
            <thead><tr><th>#</th><th>الوحدة</th><th>الكورس</th><th>عدد الدروس</th><th>الترتيب</th><th>الحالة</th><th>الإجراءات</th></tr></thead>
            <tbody>
                <tr><td>1</td><td><strong>المعادلات الخطية</strong></td><td>الرياضيات - المراجعة الشاملة</td><td><span class="badge badge-info">8</span></td><td>1</td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="{{ route('admin.units.edit', 1) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>2</td><td><strong>التفاضل والتكامل</strong></td><td>الرياضيات - المراجعة الشاملة</td><td><span class="badge badge-info">12</span></td><td>2</td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="{{ route('admin.units.edit', 2) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>3</td><td><strong>الحركة والقوة</strong></td><td>الفيزياء - الأساسيات</td><td><span class="badge badge-info">6</span></td><td>1</td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="{{ route('admin.units.edit', 3) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
