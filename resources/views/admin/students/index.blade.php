@extends('layouts.admin')
@section('title', 'الطلاب')
@section('page-title', 'الطلاب')
@section('breadcrumb')<li class="breadcrumb-item">المستخدمين</li><li class="breadcrumb-item active">الطلاب</li>@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-user-graduate"></i> قائمة الطلاب</h3>
        <div class="card-tools"><div class="input-group input-group-sm" style="width:250px;"><input type="text" class="form-control" placeholder="بحث عن طالب..."><div class="input-group-append"><button class="btn btn-default"><i class="fas fa-search"></i></button></div></div></div>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped">
            <thead><tr><th>#</th><th>الاسم</th><th>البريد الإلكتروني</th><th>الصف</th><th>هاتف ولي الأمر</th><th>الاشتراكات</th><th>الحالة</th><th>الإجراءات</th></tr></thead>
            <tbody>
                <tr><td>1</td><td><img src="https://ui-avatars.com/api/?name=مريم+أحمد&background=e74a3b&color=fff&size=32" class="img-circle" style="width:32px;height:32px;margin-left:8px;">مريم أحمد</td><td>mariam@example.com</td><td><span class="badge badge-info">ثانية إعدادي</span></td><td>01012345678</td><td><span class="badge badge-success">3 نشطة</span></td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td></tr>
                <tr><td>2</td><td><img src="https://ui-avatars.com/api/?name=علي+خالد&background=f6c23e&color=fff&size=32" class="img-circle" style="width:32px;height:32px;margin-left:8px;">علي خالد</td><td>ali@example.com</td><td><span class="badge badge-warning">أولى ثانوي</span></td><td>01098765432</td><td><span class="badge badge-info">2 نشطة</span></td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td></tr>
                <tr><td>3</td><td><img src="https://ui-avatars.com/api/?name=فاطمة+حسن&background=36b9cc&color=fff&size=32" class="img-circle" style="width:32px;height:32px;margin-left:8px;">فاطمة حسن</td><td>fatima@example.com</td><td><span class="badge badge-info">ثالثة إعدادي</span></td><td>01155555555</td><td><span class="badge badge-secondary">0</span></td><td><span class="badge badge-danger">غير نشط</span></td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td></tr>
            </tbody>
        </table>
    </div>
    <div class="card-footer clearfix"><ul class="pagination pagination-sm m-0" style="float:left;"><li class="page-item active"><a class="page-link" href="#">1</a></li><li class="page-item"><a class="page-link" href="#">2</a></li></ul></div>
</div>
@endsection
