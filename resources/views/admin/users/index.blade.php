@extends('layouts.admin')

@section('title', 'إدارة المستخدمين')
@section('page-title', 'إدارة المستخدمين')
@section('breadcrumb')
    <li class="breadcrumb-item active">كل المستخدمين</li>
@endsection

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary" id="btn-add-user">
            <i class="fas fa-plus"></i> إضافة مستخدم جديد
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-users"></i> قائمة المستخدمين</h3>
        <div class="card-tools">
            <div class="input-group input-group-sm" style="width: 250px;">
                <input type="text" class="form-control" placeholder="بحث عن مستخدم...">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-default">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped">
            <thead>
                <tr>
                    <th style="width: 10px">#</th>
                    <th>الاسم</th>
                    <th>البريد الإلكتروني</th>
                    <th>الدور</th>
                    <th>الهاتف</th>
                    <th>الحالة</th>
                    <th>تاريخ التسجيل</th>
                    <th style="width: 150px">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>
                        <img src="https://ui-avatars.com/api/?name=أحمد+محمد&background=4e73df&color=fff&size=32" class="img-circle" style="width:32px;height:32px;margin-left:8px;">
                        أحمد محمد
                    </td>
                    <td>ahmed@example.com</td>
                    <td><span class="badge badge-primary">مدرس</span></td>
                    <td>01012345678</td>
                    <td><span class="status-dot active"></span> نشط</td>
                    <td>2026-03-15</td>
                    <td class="table-actions">
                        <a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                        <a href="#" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>
                        <img src="https://ui-avatars.com/api/?name=مريم+أحمد&background=1cc88a&color=fff&size=32" class="img-circle" style="width:32px;height:32px;margin-left:8px;">
                        مريم أحمد
                    </td>
                    <td>mariam@example.com</td>
                    <td><span class="badge badge-success">طالب</span></td>
                    <td>01098765432</td>
                    <td><span class="status-dot active"></span> نشط</td>
                    <td>2026-03-20</td>
                    <td class="table-actions">
                        <a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                        <a href="#" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>
                        <img src="https://ui-avatars.com/api/?name=علي+خالد&background=f6c23e&color=fff&size=32" class="img-circle" style="width:32px;height:32px;margin-left:8px;">
                        علي خالد
                    </td>
                    <td>ali@example.com</td>
                    <td><span class="badge badge-danger">مدير</span></td>
                    <td>01155555555</td>
                    <td><span class="status-dot active"></span> نشط</td>
                    <td>2026-01-10</td>
                    <td class="table-actions">
                        <a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                        <a href="#" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>
                        <img src="https://ui-avatars.com/api/?name=فاطمة+حسن&background=e74a3b&color=fff&size=32" class="img-circle" style="width:32px;height:32px;margin-left:8px;">
                        فاطمة حسن
                    </td>
                    <td>fatima@example.com</td>
                    <td><span class="badge badge-success">طالب</span></td>
                    <td>01234567890</td>
                    <td><span class="status-dot inactive"></span> غير نشط</td>
                    <td>2026-02-28</td>
                    <td class="table-actions">
                        <a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                        <a href="#" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>
                        <img src="https://ui-avatars.com/api/?name=محمد+سعيد&background=36b9cc&color=fff&size=32" class="img-circle" style="width:32px;height:32px;margin-left:8px;">
                        محمد سعيد
                    </td>
                    <td>mohammed@example.com</td>
                    <td><span class="badge badge-primary">مدرس</span></td>
                    <td>01199999999</td>
                    <td><span class="status-dot active"></span> نشط</td>
                    <td>2026-03-01</td>
                    <td class="table-actions">
                        <a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                        <a href="#" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="card-footer clearfix">
        <ul class="pagination pagination-sm m-0" style="float: left;">
            <li class="page-item"><a class="page-link" href="#">«</a></li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item"><a class="page-link" href="#">»</a></li>
        </ul>
        <span class="text-muted" style="float: right; line-height: 30px;">عرض 1-5 من 150 مستخدم</span>
    </div>
</div>
@endsection
