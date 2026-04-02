@extends('layouts.admin')
@section('title', 'محادثات الذكاء الاصطناعي')
@section('page-title', 'محادثات الذكاء الاصطناعي')
@section('breadcrumb')<li class="breadcrumb-item">نظام AI</li><li class="breadcrumb-item active">المحادثات</li>@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-robot"></i> محادثات AI</h3></div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped">
            <thead><tr><th>#</th><th>الطالب</th><th>الدرس المرتبط</th><th>العنوان</th><th>عدد الرسائل</th><th>الحالة</th><th>التاريخ</th><th>الإجراءات</th></tr></thead>
            <tbody>
                <tr><td>1</td><td>مريم أحمد</td><td>المعادلات التربيعية</td><td>شرح حل المعادلة التربيعية</td><td><span class="badge badge-info">12</span></td><td><span class="badge badge-success">نشط</span></td><td>2026-04-01</td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td></tr>
                <tr><td>2</td><td>أحمد محمد</td><td>قوانين نيوتن</td><td>سؤال عن القانون الثالث</td><td><span class="badge badge-info">8</span></td><td><span class="badge badge-success">نشط</span></td><td>2026-03-31</td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td></tr>
                <tr><td>3</td><td>علي خالد</td><td>--</td><td>مراجعة عامة في الكيمياء</td><td><span class="badge badge-info">5</span></td><td><span class="badge badge-secondary">مغلق</span></td><td>2026-03-28</td><td class="table-actions"><a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
