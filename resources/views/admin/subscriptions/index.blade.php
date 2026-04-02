@extends('layouts.admin')
@section('title', 'إدارة الاشتراكات')
@section('page-title', 'إدارة الاشتراكات')
@section('breadcrumb')<li class="breadcrumb-item">المالية</li><li class="breadcrumb-item active">الاشتراكات</li>@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-id-card"></i> قائمة الاشتراكات</h3>
        <div class="card-tools"><div class="input-group input-group-sm" style="width:250px;"><input type="text" class="form-control" placeholder="بحث..."><div class="input-group-append"><button class="btn btn-default"><i class="fas fa-search"></i></button></div></div></div>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped">
            <thead><tr><th>#</th><th>الطالب</th><th>الكورس</th><th>تاريخ البدء</th><th>تاريخ الانتهاء</th><th>المبلغ</th><th>الحالة</th><th>تجديد تلقائي</th><th>الإجراءات</th></tr></thead>
            <tbody>
                <tr><td>1</td><td>أحمد محمد</td><td>الرياضيات - المراجعة الشاملة</td><td>2026-03-01</td><td>2026-03-31</td><td>150 ج.م</td><td><span class="badge badge-success">نشط</span></td><td><span class="badge badge-info">نعم</span></td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a><button class="btn btn-sm btn-danger" title="إلغاء"><i class="fas fa-ban"></i></button></td></tr>
                <tr><td>2</td><td>مريم أحمد</td><td>الفيزياء - الأساسيات</td><td>2026-03-15</td><td>2026-04-14</td><td>120 ج.م</td><td><span class="badge badge-success">نشط</span></td><td><span class="badge badge-secondary">لا</span></td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a><button class="btn btn-sm btn-danger" title="إلغاء"><i class="fas fa-ban"></i></button></td></tr>
                <tr><td>3</td><td>علي خالد</td><td>الكيمياء - تكثيف</td><td>2026-02-01</td><td>2026-02-28</td><td>200 ج.م</td><td><span class="badge badge-secondary">منتهي</span></td><td><span class="badge badge-secondary">لا</span></td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td></tr>
                <tr><td>4</td><td>فاطمة حسن</td><td>الرياضيات - المراجعة الشاملة</td><td>2026-03-20</td><td>2026-04-19</td><td>150 ج.م</td><td><span class="badge badge-warning">معلق</span></td><td><span class="badge badge-secondary">لا</span></td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a><button class="btn btn-sm btn-danger" title="إلغاء"><i class="fas fa-ban"></i></button></td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
