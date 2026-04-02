@extends('layouts.admin')
@section('title', 'تقارير الطلاب')
@section('page-title', 'تقارير الطلاب')
@section('breadcrumb')<li class="breadcrumb-item">التقارير</li><li class="breadcrumb-item active">الطلاب</li>@endsection
@section('content')
<!-- Summary -->
<div class="row">
    <div class="col-md-3"><div class="info-box"><span class="info-box-icon bg-info elevation-1"><i class="fas fa-user-graduate"></i></span><div class="info-box-content"><span class="info-box-text">إجمالي الطلاب</span><span class="info-box-number">1,250</span></div></div></div>
    <div class="col-md-3"><div class="info-box"><span class="info-box-icon bg-success elevation-1"><i class="fas fa-user-check"></i></span><div class="info-box-content"><span class="info-box-text">طلاب نشطين</span><span class="info-box-number">1,080</span></div></div></div>
    <div class="col-md-3"><div class="info-box"><span class="info-box-icon bg-warning elevation-1"><i class="fas fa-chart-line"></i></span><div class="info-box-content"><span class="info-box-text">متوسط الدرجات</span><span class="info-box-number">72%</span></div></div></div>
    <div class="col-md-3"><div class="info-box"><span class="info-box-icon bg-danger elevation-1"><i class="fas fa-user-times"></i></span><div class="info-box-content"><span class="info-box-text">غير نشطين</span><span class="info-box-number">170</span></div></div></div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-pie"></i> توزيع الطلاب حسب المرحلة</h3></div>
            <div class="card-body"><canvas id="studentsChart" style="height:280px;"></canvas></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-line"></i> تسجيل الطلاب الجدد (آخر 6 أشهر)</h3></div>
            <div class="card-body"><canvas id="registrationChart" style="height:280px;"></canvas></div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-trophy"></i> أفضل 5 طلاب</h3></div>
    <div class="card-body p-0">
        <table class="table table-hover">
            <thead><tr><th>#</th><th>الطالب</th><th>الصف</th><th>عدد الامتحانات</th><th>متوسط الدرجات</th><th>نسبة النجاح</th></tr></thead>
            <tbody>
                <tr><td>1</td><td><i class="fas fa-medal text-warning"></i> مريم أحمد</td><td>ثانية إعدادي</td><td>15</td><td>92%</td><td><div class="progress" style="height:20px;"><div class="progress-bar bg-success" style="width:95%">95%</div></div></td></tr>
                <tr><td>2</td><td><i class="fas fa-medal text-secondary"></i> أحمد محمد</td><td>ثالثة ثانوي</td><td>12</td><td>88%</td><td><div class="progress" style="height:20px;"><div class="progress-bar bg-success" style="width:90%">90%</div></div></td></tr>
                <tr><td>3</td><td><i class="fas fa-medal" style="color:#cd7f32;"></i> علي خالد</td><td>أولى ثانوي</td><td>10</td><td>85%</td><td><div class="progress" style="height:20px;"><div class="progress-bar bg-info" style="width:85%">85%</div></div></td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('studentsChart'), {type:'doughnut',data:{labels:['ابتدائي','إعدادي','ثانوي'],datasets:[{data:[420,380,450],backgroundColor:['rgba(78,115,223,0.8)','rgba(28,200,138,0.8)','rgba(246,194,62,0.8)'],borderWidth:2,hoverOffset:8}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom',rtl:true,labels:{font:{family:'Cairo'}}}},cutout:'60%'}});
new Chart(document.getElementById('registrationChart'), {type:'line',data:{labels:['نوفمبر','ديسمبر','يناير','فبراير','مارس','أبريل'],datasets:[{label:'طلاب جدد',data:[45,62,78,55,90,120],borderColor:'rgba(78,115,223,1)',backgroundColor:'rgba(78,115,223,0.1)',fill:true,tension:0.4,borderWidth:2}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{font:{family:'Cairo'}}},x:{ticks:{font:{family:'Cairo'}}}}}});
</script>
@endpush
