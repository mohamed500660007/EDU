@extends('layouts.admin')
@section('title', 'تقارير الامتحانات')
@section('page-title', 'تقارير الامتحانات')
@section('breadcrumb')<li class="breadcrumb-item">التقارير</li><li class="breadcrumb-item active">الامتحانات</li>@endsection
@section('content')
<div class="row">
    <div class="col-md-3"><div class="info-box"><span class="info-box-icon bg-primary elevation-1"><i class="fas fa-clipboard-list"></i></span><div class="info-box-content"><span class="info-box-text">إجمالي الامتحانات</span><span class="info-box-number">156</span></div></div></div>
    <div class="col-md-3"><div class="info-box"><span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-double"></i></span><div class="info-box-content"><span class="info-box-text">إجمالي المحاولات</span><span class="info-box-number">2,340</span></div></div></div>
    <div class="col-md-3"><div class="info-box"><span class="info-box-icon bg-info elevation-1"><i class="fas fa-percentage"></i></span><div class="info-box-content"><span class="info-box-text">متوسط النجاح</span><span class="info-box-number">74%</span></div></div></div>
    <div class="col-md-3"><div class="info-box"><span class="info-box-icon bg-warning elevation-1"><i class="fas fa-robot"></i></span><div class="info-box-content"><span class="info-box-text">امتحانات AI</span><span class="info-box-number">45</span></div></div></div>
</div>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-table"></i> إحصائيات الامتحانات حسب المادة</h3></div>
    <div class="card-body p-0">
        <table class="table table-hover">
            <thead><tr><th>المادة</th><th>عدد الامتحانات</th><th>عدد المحاولات</th><th>متوسط الدرجات</th><th>نسبة النجاح</th><th>أعلى درجة</th><th>أقل درجة</th></tr></thead>
            <tbody>
                <tr><td>الرياضيات</td><td>42</td><td>680</td><td>75%</td><td><div class="progress" style="height:18px;"><div class="progress-bar bg-success" style="width:78%">78%</div></div></td><td><span class="badge badge-success">98%</span></td><td><span class="badge badge-danger">22%</span></td></tr>
                <tr><td>الفيزياء</td><td>38</td><td>520</td><td>70%</td><td><div class="progress" style="height:18px;"><div class="progress-bar bg-info" style="width:72%">72%</div></div></td><td><span class="badge badge-success">95%</span></td><td><span class="badge badge-danger">18%</span></td></tr>
                <tr><td>الكيمياء</td><td>35</td><td>480</td><td>68%</td><td><div class="progress" style="height:18px;"><div class="progress-bar bg-warning" style="width:65%">65%</div></div></td><td><span class="badge badge-success">92%</span></td><td><span class="badge badge-danger">15%</span></td></tr>
                <tr><td>اللغة العربية</td><td>25</td><td>380</td><td>82%</td><td><div class="progress" style="height:18px;"><div class="progress-bar bg-success" style="width:88%">88%</div></div></td><td><span class="badge badge-success">100%</span></td><td><span class="badge badge-danger">35%</span></td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
