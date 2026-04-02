@extends('layouts.admin')
@section('title', 'تقارير المدفوعات')
@section('page-title', 'تقارير المدفوعات')
@section('breadcrumb')<li class="breadcrumb-item">التقارير</li><li class="breadcrumb-item active">المدفوعات</li>@endsection
@section('content')
<div class="row">
    <div class="col-md-3"><div class="small-box bg-gradient-success"><div class="inner"><h3>87,500<sup style="font-size:14px"> ج.م</sup></h3><p>إجمالي الإيرادات</p></div><div class="icon"><i class="fas fa-money-bill-wave"></i></div><a href="#" class="small-box-footer">التفاصيل <i class="fas fa-arrow-circle-left"></i></a></div></div>
    <div class="col-md-3"><div class="small-box bg-gradient-info"><div class="inner"><h3>625</h3><p>إجمالي المعاملات</p></div><div class="icon"><i class="fas fa-receipt"></i></div><a href="#" class="small-box-footer">التفاصيل <i class="fas fa-arrow-circle-left"></i></a></div></div>
    <div class="col-md-3"><div class="small-box bg-gradient-warning"><div class="inner"><h3>140<sup style="font-size:14px"> ج.م</sup></h3><p>متوسط قيمة المعاملة</p></div><div class="icon"><i class="fas fa-calculator"></i></div><a href="#" class="small-box-footer">التفاصيل <i class="fas fa-arrow-circle-left"></i></a></div></div>
    <div class="col-md-3"><div class="small-box bg-gradient-danger"><div class="inner"><h3>2.1%</h3><p>نسبة الفشل</p></div><div class="icon"><i class="fas fa-exclamation-triangle"></i></div><a href="#" class="small-box-footer">التفاصيل <i class="fas fa-arrow-circle-left"></i></a></div></div>
</div>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-area"></i> الإيرادات الشهرية</h3></div>
    <div class="card-body"><canvas id="revenueChart" style="height:300px;"></canvas></div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('revenueChart'), {type:'bar',data:{labels:['يناير','فبراير','مارس','أبريل','مايو','يونيو'],datasets:[{label:'الإيرادات (ج.م)',data:[12500,15800,14200,18500,16700,21000],backgroundColor:'rgba(28,200,138,0.7)',borderColor:'rgba(28,200,138,1)',borderWidth:2,borderRadius:6}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{font:{family:'Cairo'},callback:v=>v.toLocaleString()+' ج.م'}},x:{ticks:{font:{family:'Cairo'}}}}}});
</script>
@endpush
