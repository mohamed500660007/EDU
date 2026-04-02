@extends('layouts.admin')
@section('title', 'إدارة الكورسات')
@section('page-title', 'إدارة الكورسات')
@section('breadcrumb')
    <li class="breadcrumb-item">المحتوى التعليمي</li>
    <li class="breadcrumb-item active">الكورسات</li>
@endsection
@section('content')
<div class="row mb-3"><div class="col-12"><a href="{{ route('admin.courses.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> إضافة كورس جديد</a></div></div>
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-book-open"></i> قائمة الكورسات</h3>
        <div class="card-tools">
            <div class="input-group input-group-sm" style="width: 250px;">
                <input type="text" class="form-control" placeholder="بحث عن كورس...">
                <div class="input-group-append"><button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button></div>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped">
            <thead><tr><th>#</th><th>الكورس</th><th>المادة</th><th>المدرس</th><th>النوع</th><th>السعر</th><th>المدة</th><th>الحالة</th><th>الإجراءات</th></tr></thead>
            <tbody>
                <tr><td>1</td><td><strong>الرياضيات - المراجعة الشاملة</strong></td><td>رياضيات</td><td>أ. أحمد محمد</td><td><span class="badge badge-primary">مراجعة</span></td><td>150 ج.م</td><td>30 يوم</td><td><span class="badge badge-success">نشط</span></td>
                    <td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a><a href="{{ route('admin.courses.edit', 1) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>2</td><td><strong>الفيزياء - الأساسيات</strong></td><td>فيزياء</td><td>أ. محمد سعيد</td><td><span class="badge badge-success">أساسي</span></td><td>120 ج.م</td><td>30 يوم</td><td><span class="badge badge-success">نشط</span></td>
                    <td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a><a href="{{ route('admin.courses.edit', 2) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>3</td><td><strong>الكيمياء - تكثيف ليلة الامتحان</strong></td><td>كيمياء</td><td>أ. أحمد محمد</td><td><span class="badge badge-danger">تكثيف</span></td><td>200 ج.م</td><td>7 أيام</td><td><span class="badge badge-success">نشط</span></td>
                    <td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a><a href="{{ route('admin.courses.edit', 3) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
            </tbody>
        </table>
    </div>
    <div class="card-footer clearfix">
        <ul class="pagination pagination-sm m-0" style="float: left;"><li class="page-item active"><a class="page-link" href="#">1</a></li><li class="page-item"><a class="page-link" href="#">2</a></li></ul>
    </div>
</div>
@endsection
