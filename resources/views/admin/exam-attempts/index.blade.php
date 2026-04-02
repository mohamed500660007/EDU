@extends('layouts.admin')
@section('title', 'محاولات الامتحانات')
@section('page-title', 'محاولات الامتحانات')
@section('breadcrumb')<li class="breadcrumb-item">نظام الامتحانات</li><li class="breadcrumb-item active">المحاولات</li>@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-file-signature"></i> محاولات الامتحانات</h3></div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped">
            <thead><tr><th>#</th><th>الطالب</th><th>الامتحان</th><th>تاريخ البدء</th><th>الوقت المستغرق</th><th>الدرجة</th><th>النسبة</th><th>الحالة</th><th>النتيجة</th><th>الإجراءات</th></tr></thead>
            <tbody>
                <tr><td>1</td><td>أحمد محمد</td><td>الكيمياء - اختبار شهري</td><td>2026-04-01 10:00</td><td>25 دقيقة</td><td>85/100</td><td>85%</td><td><span class="badge badge-success">تم التصحيح</span></td><td><span class="badge badge-success">ناجح</span></td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td></tr>
                <tr><td>2</td><td>مريم أحمد</td><td>الكيمياء - اختبار شهري</td><td>2026-04-01 10:05</td><td>28 دقيقة</td><td>92/100</td><td>92%</td><td><span class="badge badge-success">تم التصحيح</span></td><td><span class="badge badge-success">ناجح</span></td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td></tr>
                <tr><td>3</td><td>علي خالد</td><td>الرياضيات - الوحدة الأولى</td><td>2026-04-01 14:00</td><td>40 دقيقة</td><td>45/75</td><td>60%</td><td><span class="badge badge-success">تم التصحيح</span></td><td><span class="badge badge-success">ناجح</span></td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td></tr>
                <tr><td>4</td><td>فاطمة حسن</td><td>الرياضيات - الوحدة الأولى</td><td>2026-04-01 14:10</td><td>--</td><td>--</td><td>--</td><td><span class="badge badge-warning">جاري</span></td><td>--</td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td></tr>
                <tr><td>5</td><td>محمد سعيد</td><td>الكيمياء - اختبار شهري</td><td>2026-04-01 10:15</td><td>30 دقيقة</td><td>35/100</td><td>35%</td><td><span class="badge badge-success">تم التصحيح</span></td><td><span class="badge badge-danger">راسب</span></td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td></tr>
            </tbody>
        </table>
    </div>
    <div class="card-footer clearfix">
        <ul class="pagination pagination-sm m-0" style="float: left;"><li class="page-item active"><a class="page-link" href="#">1</a></li><li class="page-item"><a class="page-link" href="#">2</a></li></ul>
    </div>
</div>
@endsection
