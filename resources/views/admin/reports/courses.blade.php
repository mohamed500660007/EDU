@extends('layouts.admin')
@section('title', 'تقارير الكورسات')
@section('page-title', 'تقارير الكورسات')
@section('breadcrumb')<li class="breadcrumb-item">التقارير</li><li class="breadcrumb-item active">الكورسات</li>@endsection
@section('content')
<div class="row">
    <div class="col-md-3"><div class="info-box"><span class="info-box-icon bg-primary elevation-1"><i class="fas fa-book-open"></i></span><div class="info-box-content"><span class="info-box-text">إجمالي الكورسات</span><span class="info-box-number">48</span></div></div></div>
    <div class="col-md-3"><div class="info-box"><span class="info-box-icon bg-success elevation-1"><i class="fas fa-play-circle"></i></span><div class="info-box-content"><span class="info-box-text">كورسات نشطة</span><span class="info-box-number">42</span></div></div></div>
    <div class="col-md-3"><div class="info-box"><span class="info-box-icon bg-info elevation-1"><i class="fas fa-video"></i></span><div class="info-box-content"><span class="info-box-text">إجمالي الدروس</span><span class="info-box-number">356</span></div></div></div>
    <div class="col-md-3"><div class="info-box"><span class="info-box-icon bg-warning elevation-1"><i class="fas fa-cubes"></i></span><div class="info-box-content"><span class="info-box-text">إجمالي الوحدات</span><span class="info-box-number">85</span></div></div></div>
</div>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-bar"></i> أداء الكورسات</h3></div>
    <div class="card-body p-0">
        <table class="table table-hover">
            <thead><tr><th>الكورس</th><th>المادة</th><th>النوع</th><th>الطلاب</th><th>الإيرادات</th><th>متوسط التقييم</th><th>معدل الإكمال</th></tr></thead>
            <tbody>
                <tr><td>الرياضيات - المراجعة الشاملة</td><td>رياضيات</td><td><span class="badge badge-primary">مراجعة</span></td><td>45</td><td>6,750 ج.م</td><td><i class="fas fa-star text-warning"></i> 4.8</td><td><div class="progress" style="height:18px;"><div class="progress-bar bg-success" style="width:78%">78%</div></div></td></tr>
                <tr><td>الفيزياء - الأساسيات</td><td>فيزياء</td><td><span class="badge badge-success">أساسي</span></td><td>38</td><td>4,560 ج.م</td><td><i class="fas fa-star text-warning"></i> 4.5</td><td><div class="progress" style="height:18px;"><div class="progress-bar bg-info" style="width:65%">65%</div></div></td></tr>
                <tr><td>الكيمياء - تكثيف</td><td>كيمياء</td><td><span class="badge badge-danger">تكثيف</span></td><td>32</td><td>6,400 ج.م</td><td><i class="fas fa-star text-warning"></i> 4.7</td><td><div class="progress" style="height:18px;"><div class="progress-bar bg-warning" style="width:92%">92%</div></div></td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
