@extends('layouts.admin')
@section('title', 'إدارة الدروس')
@section('page-title', 'إدارة الدروس')
@section('breadcrumb')<li class="breadcrumb-item">المحتوى التعليمي</li><li class="breadcrumb-item active">الدروس</li>@endsection
@section('content')
<div class="row mb-3"><div class="col-12"><a href="{{ route('admin.lessons.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> إضافة درس جديد</a></div></div>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-video"></i> قائمة الدروس</h3></div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped">
            <thead><tr><th>#</th><th>الدرس</th><th>الوحدة</th><th>الفيديو</th><th>PDF</th><th>مجاني</th><th>الترتيب</th><th>الحالة</th><th>الإجراءات</th></tr></thead>
            <tbody>
                <tr><td>1</td><td><strong>مقدمة في المعادلات</strong></td><td>المعادلات الخطية</td><td><span class="badge badge-info"><i class="fas fa-video"></i> 15:30</span></td><td><span class="badge badge-success"><i class="fas fa-file-pdf"></i></span></td><td><span class="badge badge-success">نعم</span></td><td>1</td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="{{ route('admin.lessons.edit', 1) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>2</td><td><strong>حل المعادلات من الدرجة الأولى</strong></td><td>المعادلات الخطية</td><td><span class="badge badge-info"><i class="fas fa-video"></i> 22:45</span></td><td><span class="badge badge-success"><i class="fas fa-file-pdf"></i></span></td><td><span class="badge badge-secondary">لا</span></td><td>2</td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="{{ route('admin.lessons.edit', 2) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>3</td><td><strong>تطبيقات على المعادلات</strong></td><td>المعادلات الخطية</td><td><span class="badge badge-secondary"><i class="fas fa-video-slash"></i> لا يوجد</span></td><td><span class="badge badge-secondary">-</span></td><td><span class="badge badge-secondary">لا</span></td><td>3</td><td><span class="badge badge-warning">مسودة</span></td><td class="table-actions"><a href="{{ route('admin.lessons.edit', 3) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
