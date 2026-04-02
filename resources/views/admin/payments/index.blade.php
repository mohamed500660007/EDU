@extends('layouts.admin')
@section('title', 'إدارة المدفوعات')
@section('page-title', 'إدارة المدفوعات')
@section('breadcrumb')<li class="breadcrumb-item">المالية</li><li class="breadcrumb-item active">المدفوعات</li>@endsection
@section('content')
<!-- Summary Cards -->
<div class="row">
    <div class="col-md-3"><div class="info-box"><span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-circle"></i></span><div class="info-box-content"><span class="info-box-text">مدفوعات ناجحة</span><span class="info-box-number">45,200 ج.م</span></div></div></div>
    <div class="col-md-3"><div class="info-box"><span class="info-box-icon bg-warning elevation-1"><i class="fas fa-clock"></i></span><div class="info-box-content"><span class="info-box-text">معلقة</span><span class="info-box-number">3,500 ج.م</span></div></div></div>
    <div class="col-md-3"><div class="info-box"><span class="info-box-icon bg-danger elevation-1"><i class="fas fa-times-circle"></i></span><div class="info-box-content"><span class="info-box-text">فاشلة</span><span class="info-box-number">1,200 ج.م</span></div></div></div>
    <div class="col-md-3"><div class="info-box"><span class="info-box-icon bg-info elevation-1"><i class="fas fa-undo"></i></span><div class="info-box-content"><span class="info-box-text">مسترجعة</span><span class="info-box-number">800 ج.م</span></div></div></div>
</div>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-money-bill-wave"></i> سجل المدفوعات</h3></div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped">
            <thead><tr><th>#</th><th>الطالب</th><th>الكورس</th><th>المبلغ</th><th>العملة</th><th>طريقة الدفع</th><th>الحالة</th><th>رقم المعاملة</th><th>التاريخ</th><th>الإجراءات</th></tr></thead>
            <tbody>
                <tr><td>1</td><td>أحمد محمد</td><td>الرياضيات - المراجعة</td><td>150.00</td><td>EGP</td><td><i class="fas fa-credit-card"></i> بطاقة</td><td><span class="badge badge-success">ناجحة</span></td><td><code>TXN_001234</code></td><td>2026-04-01</td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td></tr>
                <tr><td>2</td><td>مريم أحمد</td><td>الفيزياء - الأساسيات</td><td>120.00</td><td>EGP</td><td><i class="fas fa-wallet"></i> محفظة</td><td><span class="badge badge-success">ناجحة</span></td><td><code>TXN_001235</code></td><td>2026-03-31</td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td></tr>
                <tr><td>3</td><td>فاطمة حسن</td><td>الرياضيات - المراجعة</td><td>150.00</td><td>EGP</td><td><i class="fas fa-credit-card"></i> بطاقة</td><td><span class="badge badge-warning">معلقة</span></td><td><code>TXN_001236</code></td><td>2026-03-30</td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td></tr>
                <tr><td>4</td><td>محمد سعيد</td><td>الكيمياء - تكثيف</td><td>200.00</td><td>EGP</td><td><i class="fas fa-university"></i> تحويل بنكي</td><td><span class="badge badge-danger">فاشلة</span></td><td><code>TXN_001237</code></td><td>2026-03-29</td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td></tr>
            </tbody>
        </table>
    </div>
    <div class="card-footer clearfix">
        <ul class="pagination pagination-sm m-0" style="float: left;"><li class="page-item active"><a class="page-link" href="#">1</a></li><li class="page-item"><a class="page-link" href="#">2</a></li></ul>
    </div>
</div>
@endsection
