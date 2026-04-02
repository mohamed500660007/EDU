@extends('layouts.admin')
@section('title', 'كوبونات الخصم')
@section('page-title', 'كوبونات الخصم')
@section('breadcrumb')<li class="breadcrumb-item">المالية</li><li class="breadcrumb-item active">الكوبونات</li>@endsection
@section('content')
<div class="row mb-3"><div class="col-12"><a href="{{ route('admin.coupons.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> إضافة كوبون جديد</a></div></div>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-tags"></i> قائمة الكوبونات</h3></div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped">
            <thead><tr><th>#</th><th>الكود</th><th>النوع</th><th>القيمة</th><th>الحد الأقصى</th><th>الاستخدام</th><th>صالح من</th><th>صالح حتى</th><th>الحالة</th><th>الإجراءات</th></tr></thead>
            <tbody>
                <tr><td>1</td><td><code class="text-primary" style="font-size:14px;">WELCOME50</code></td><td><span class="badge badge-info">نسبة مئوية</span></td><td>50%</td><td>100 ج.م</td><td>12 / 50</td><td>2026-03-01</td><td>2026-06-30</td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="{{ route('admin.coupons.edit', 1) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>2</td><td><code class="text-primary" style="font-size:14px;">SAVE30</code></td><td><span class="badge badge-warning">مبلغ ثابت</span></td><td>30 ج.م</td><td>--</td><td>25 / 100</td><td>2026-03-15</td><td>2026-05-15</td><td><span class="badge badge-success">نشط</span></td><td class="table-actions"><a href="{{ route('admin.coupons.edit', 2) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>3</td><td><code class="text-primary" style="font-size:14px;">SUMMER2026</code></td><td><span class="badge badge-info">نسبة مئوية</span></td><td>25%</td><td>75 ج.م</td><td>0 / ∞</td><td>2026-06-01</td><td>2026-08-31</td><td><span class="badge badge-secondary">غير نشط</span></td><td class="table-actions"><a href="{{ route('admin.coupons.edit', 3) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
