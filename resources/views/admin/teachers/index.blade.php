@extends('layouts.admin')
@section('title', 'المدرسين')
@section('page-title', 'المدرسين')
@section('breadcrumb')<li class="breadcrumb-item">المستخدمين</li><li class="breadcrumb-item active">المدرسين</li>@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-chalkboard-teacher"></i> قائمة المدرسين</h3></div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped">
            <thead><tr><th>#</th><th>الاسم</th><th>البريد الإلكتروني</th><th>التخصص</th><th>عدد الكورسات</th><th>عدد الامتحانات</th><th>الحالة</th><th>الإجراءات</th></tr></thead>
            <tbody>
                <tr><td>1</td><td><img src="https://ui-avatars.com/api/?name=أحمد+محمد&background=4e73df&color=fff&size=32" class="img-circle" style="width:32px;height:32px;margin-left:8px;">أ. أحمد محمد</td><td>ahmed.teacher@example.com</td><td>رياضيات وكيمياء</td><td><span class="badge badge-info">5</span></td><td><span class="badge badge-warning">12</span></td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td></tr>
                <tr><td>2</td><td><img src="https://ui-avatars.com/api/?name=محمد+سعيد&background=1cc88a&color=fff&size=32" class="img-circle" style="width:32px;height:32px;margin-left:8px;">أ. محمد سعيد</td><td>mohammed.teacher@example.com</td><td>فيزياء</td><td><span class="badge badge-info">3</span></td><td><span class="badge badge-warning">8</span></td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
