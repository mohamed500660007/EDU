@extends('layouts.admin')

@section('title', 'لوحة التحكم')
@section('page-title', 'لوحة التحكم')
@section('breadcrumb')
    <li class="breadcrumb-item active">نظرة عامة</li>
@endsection

@section('content')
<!-- Row 1: Main Statistics -->
<div class="row">
    <div class="col-lg-3 col-md-6 col-6">
        <div class="small-box bg-gradient-primary">
            <div class="inner">
                <h3>1,250</h3>
                <p>إجمالي الطلاب</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <a href="{{ route('admin.students.index') }}" class="small-box-footer" id="stat-students">
                عرض التفاصيل <i class="fas fa-arrow-circle-left"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-6">
        <div class="small-box bg-gradient-success">
            <div class="inner">
                <h3>48</h3>
                <p>إجمالي الكورسات</p>
            </div>
            <div class="icon">
                <i class="fas fa-book-open"></i>
            </div>
            <a href="{{ route('admin.courses.index') }}" class="small-box-footer" id="stat-courses">
                عرض التفاصيل <i class="fas fa-arrow-circle-left"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-6">
        <div class="small-box bg-gradient-warning">
            <div class="inner">
                <h3>156</h3>
                <p>الامتحانات</p>
            </div>
            <div class="icon">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <a href="{{ route('admin.exams.index') }}" class="small-box-footer" id="stat-exams">
                عرض التفاصيل <i class="fas fa-arrow-circle-left"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-6">
        <div class="small-box bg-gradient-danger">
            <div class="inner">
                <h3>87,500<sup style="font-size: 16px"> ج.م</sup></h3>
                <p>إجمالي الإيرادات</p>
            </div>
            <div class="icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <a href="{{ route('admin.reports.payments') }}" class="small-box-footer" id="stat-revenue">
                عرض التفاصيل <i class="fas fa-arrow-circle-left"></i>
            </a>
        </div>
    </div>
</div>

<!-- Row 2: Secondary Stats -->
<div class="row">
    <div class="col-lg-3 col-md-6 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-chalkboard-teacher"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">المدرسين</span>
                <span class="info-box-number">15</span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-school"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">المراحل الدراسية</span>
                <span class="info-box-number">3</span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-layer-group"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">المواد الدراسية</span>
                <span class="info-box-number">24</span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-tags"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">الاشتراكات النشطة</span>
                <span class="info-box-number">890</span>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: Charts -->
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-pie"></i>
                    توزيع الطلاب حسب المراحل
                </h3>
            </div>
            <div class="card-body">
                <canvas id="studentsByStageChart" style="min-height: 280px; height: 280px; max-height: 280px;"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-bar"></i>
                    الإيرادات الشهرية (جنيه مصري)
                </h3>
            </div>
            <div class="card-body">
                <canvas id="monthlyRevenueChart" style="min-height: 280px; height: 280px; max-height: 280px;"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Row 4: Recent Activity + Recent Students -->
<div class="row">
    <!-- Recent Activity Timeline -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-clock"></i> النشاط الأخير
                </h3>
                <div class="card-tools">
                    <span class="badge badge-danger">جديد</span>
                </div>
            </div>
            <div class="card-body">
                <div class="timeline timeline-inverse">
                    <div class="time-label">
                        <span class="bg-danger">اليوم</span>
                    </div>
                    <div>
                        <i class="fas fa-user-plus bg-success"></i>
                        <div class="timeline-item">
                            <span class="time"><i class="far fa-clock"></i> منذ 30 دقيقة</span>
                            <h3 class="timeline-header"><a href="#">أحمد محمد</a> سجل في المنصة</h3>
                            <div class="timeline-body">طالب جديد في الصف الثالث الثانوي</div>
                        </div>
                    </div>
                    <div>
                        <i class="fas fa-credit-card bg-info"></i>
                        <div class="timeline-item">
                            <span class="time"><i class="far fa-clock"></i> منذ ساعة</span>
                            <h3 class="timeline-header">عملية دفع ناجحة</h3>
                            <div class="timeline-body">
                                <span class="badge badge-success">150 ج.م</span> اشتراك في كورس الرياضيات - المراجعة الشاملة
                            </div>
                        </div>
                    </div>
                    <div>
                        <i class="fas fa-clipboard-check bg-warning"></i>
                        <div class="timeline-item">
                            <span class="time"><i class="far fa-clock"></i> منذ 3 ساعات</span>
                            <h3 class="timeline-header">امتحان جديد تم إنشاؤه</h3>
                            <div class="timeline-body">امتحان الكيمياء - اختبار الوحدة الثانية (AI Generated)</div>
                        </div>
                    </div>
                    <div class="time-label">
                        <span class="bg-info">أمس</span>
                    </div>
                    <div>
                        <i class="fas fa-robot bg-purple"></i>
                        <div class="timeline-item">
                            <span class="time"><i class="far fa-clock"></i> 8:00 م</span>
                            <h3 class="timeline-header">محادثة AI جديدة</h3>
                            <div class="timeline-body">مريم أحمد سألت عن حل المعادلات التربيعية</div>
                        </div>
                    </div>
                    <div>
                        <i class="fas fa-envelope bg-primary"></i>
                        <div class="timeline-item">
                            <span class="time"><i class="far fa-clock"></i> 5:30 م</span>
                            <h3 class="timeline-header">إشعار تم إرساله</h3>
                            <div class="timeline-body">تذكير بموعد امتحان الفيزياء لطلاب الثانوية</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Students -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user-graduate"></i> الطلاب المسجلون حديثاً
                </h3>
                <div class="card-tools">
                    <a href="{{ route('admin.students.index') }}" class="btn btn-tool">
                        <i class="fas fa-arrow-left"></i> عرض الكل
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>الاسم</th>
                            <th>البريد الإلكتروني</th>
                            <th>الصف</th>
                            <th>تاريخ التسجيل</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>أحمد محمد علي</td>
                            <td>ahmed@example.com</td>
                            <td><span class="badge badge-info">ثالثة ثانوي</span></td>
                            <td>2026-04-02</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>مريم أحمد حسن</td>
                            <td>mariam@example.com</td>
                            <td><span class="badge badge-success">ثانية إعدادي</span></td>
                            <td>2026-04-01</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>علي خالد محمود</td>
                            <td>ali@example.com</td>
                            <td><span class="badge badge-warning">أولى ثانوي</span></td>
                            <td>2026-04-01</td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>فاطمة حسن إبراهيم</td>
                            <td>fatima@example.com</td>
                            <td><span class="badge badge-info">ثالثة إعدادي</span></td>
                            <td>2026-03-31</td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td>محمد سعيد عبدالله</td>
                            <td>mohammed@example.com</td>
                            <td><span class="badge badge-success">ثانية ثانوي</span></td>
                            <td>2026-03-30</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Row 5: Popular Courses + Recent Exams -->
<div class="row">
    <!-- Popular Courses -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-fire text-danger"></i> الكورسات الأكثر شعبية
                </h3>
                <div class="card-tools">
                    <a href="{{ route('admin.courses.index') }}" class="btn btn-tool">
                        <i class="fas fa-arrow-left"></i> عرض الكل
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>الكورس</th>
                            <th>المادة</th>
                            <th>النوع</th>
                            <th>الطلاب</th>
                            <th>السعر</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>الرياضيات - المراجعة الشاملة</td>
                            <td>رياضيات</td>
                            <td><span class="badge badge-primary">مراجعة</span></td>
                            <td><span class="badge badge-info">45</span></td>
                            <td>150 ج.م</td>
                        </tr>
                        <tr>
                            <td>الفيزياء - الأساسيات</td>
                            <td>فيزياء</td>
                            <td><span class="badge badge-success">أساسي</span></td>
                            <td><span class="badge badge-info">38</span></td>
                            <td>120 ج.م</td>
                        </tr>
                        <tr>
                            <td>الكيمياء - تكثيف</td>
                            <td>كيمياء</td>
                            <td><span class="badge badge-danger">تكثيف</span></td>
                            <td><span class="badge badge-info">32</span></td>
                            <td>200 ج.م</td>
                        </tr>
                        <tr>
                            <td>اللغة العربية - المراجعة</td>
                            <td>لغة عربية</td>
                            <td><span class="badge badge-primary">مراجعة</span></td>
                            <td><span class="badge badge-info">28</span></td>
                            <td>100 ج.م</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Exams -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-file-alt"></i> الامتحانات الأخيرة
                </h3>
                <div class="card-tools">
                    <a href="{{ route('admin.exams.index') }}" class="btn btn-tool">
                        <i class="fas fa-arrow-left"></i> عرض الكل
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>الامتحان</th>
                            <th>النوع</th>
                            <th>الحالة</th>
                            <th>عدد الأسئلة</th>
                            <th>التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>الكيمياء - اختبار شهري</td>
                            <td><span class="badge badge-info"><i class="fas fa-robot"></i> AI</span></td>
                            <td><span class="badge badge-success">منشور</span></td>
                            <td>20</td>
                            <td>2026-04-01</td>
                        </tr>
                        <tr>
                            <td>الرياضيات - الوحدة الأولى</td>
                            <td><span class="badge badge-secondary">يدوي</span></td>
                            <td><span class="badge badge-success">منشور</span></td>
                            <td>15</td>
                            <td>2026-03-31</td>
                        </tr>
                        <tr>
                            <td>الفيزياء - اختبار تجريبي</td>
                            <td><span class="badge badge-secondary">يدوي</span></td>
                            <td><span class="badge badge-warning">مسودة</span></td>
                            <td>10</td>
                            <td>2026-03-30</td>
                        </tr>
                        <tr>
                            <td>اللغة الإنجليزية - نهائي</td>
                            <td><span class="badge badge-info"><i class="fas fa-robot"></i> AI</span></td>
                            <td><span class="badge badge-danger">مغلق</span></td>
                            <td>25</td>
                            <td>2026-03-29</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Students by Stage - Doughnut Chart
    const stageCtx = document.getElementById('studentsByStageChart').getContext('2d');
    new Chart(stageCtx, {
        type: 'doughnut',
        data: {
            labels: ['ابتدائي', 'إعدادي', 'ثانوي'],
            datasets: [{
                data: [420, 380, 450],
                backgroundColor: [
                    'rgba(78, 115, 223, 0.85)',
                    'rgba(28, 200, 138, 0.85)',
                    'rgba(246, 194, 62, 0.85)'
                ],
                borderColor: [
                    'rgba(78, 115, 223, 1)',
                    'rgba(28, 200, 138, 1)',
                    'rgba(246, 194, 62, 1)'
                ],
                borderWidth: 2,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    rtl: true,
                    labels: {
                        font: { family: 'Cairo', size: 13 },
                        padding: 20,
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                }
            },
            cutout: '65%'
        }
    });

    // Monthly Revenue - Bar Chart
    const revenueCtx = document.getElementById('monthlyRevenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'bar',
        data: {
            labels: ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو'],
            datasets: [{
                label: 'الإيرادات (ج.م)',
                data: [12500, 15800, 14200, 18500, 16700, 21000],
                backgroundColor: 'rgba(78, 115, 223, 0.7)',
                borderColor: 'rgba(78, 115, 223, 1)',
                borderWidth: 2,
                borderRadius: 6,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        font: { family: 'Cairo', size: 12 },
                        callback: function(val) { return val.toLocaleString() + ' ج.م'; }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    ticks: {
                        font: { family: 'Cairo', size: 12 }
                    },
                    grid: { display: false }
                }
            }
        }
    });
</script>
@endpush
