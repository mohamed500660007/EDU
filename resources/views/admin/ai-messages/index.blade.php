@extends('layouts.admin')
@section('title', 'رسائل الذكاء الاصطناعي')
@section('page-title', 'رسائل الذكاء الاصطناعي')
@section('breadcrumb')<li class="breadcrumb-item">نظام AI</li><li class="breadcrumb-item active">الرسائل</li>@endsection
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-comments"></i> سجل الرسائل</h3></div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped">
            <thead><tr><th>#</th><th>المحادثة</th><th>المرسل</th><th>المحتوى</th><th>التاريخ</th></tr></thead>
            <tbody>
                <tr><td>1</td><td>شرح حل المعادلة التربيعية</td><td><span class="badge badge-primary">طالب</span></td><td>اشرح لي كيف أحل المعادلة س² + 5س + 6 = 0</td><td>2026-04-01 14:30</td></tr>
                <tr><td>2</td><td>شرح حل المعادلة التربيعية</td><td><span class="badge badge-info"><i class="fas fa-robot"></i> AI</span></td><td>لحل المعادلة التربيعية نستخدم طريقة التحليل بالعوامل: (س+2)(س+3) = 0...</td><td>2026-04-01 14:30</td></tr>
                <tr><td>3</td><td>سؤال عن القانون الثالث</td><td><span class="badge badge-primary">طالب</span></td><td>ما هو قانون نيوتن الثالث؟</td><td>2026-03-31 16:00</td></tr>
                <tr><td>4</td><td>سؤال عن القانون الثالث</td><td><span class="badge badge-info"><i class="fas fa-robot"></i> AI</span></td><td>قانون نيوتن الثالث: لكل فعل رد فعل مساوٍ له في المقدار ومعاكس له في الاتجاه...</td><td>2026-03-31 16:00</td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
