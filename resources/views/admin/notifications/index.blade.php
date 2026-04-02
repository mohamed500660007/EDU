@extends('layouts.admin')
@section('title', 'إدارة الإشعارات')
@section('page-title', 'إدارة الإشعارات')
@section('breadcrumb')<li class="breadcrumb-item">الإعدادات</li><li class="breadcrumb-item active">الإشعارات</li>@endsection
@section('content')
<div class="row mb-3"><div class="col-12"><a href="{{ route('admin.notifications.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> إرسال إشعار جديد</a></div></div>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-bell"></i> سجل الإشعارات</h3></div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped">
            <thead><tr><th>#</th><th>المستلم</th><th>العنوان</th><th>الرسالة</th><th>النوع</th><th>الحالة</th><th>التاريخ</th><th>الإجراءات</th></tr></thead>
            <tbody>
                <tr><td>1</td><td>جميع الطلاب</td><td><strong>تذكير بموعد الامتحان</strong></td><td>تذكير بموعد امتحان الفيزياء غداً...</td><td><span class="badge badge-warning"><i class="fas fa-exclamation-triangle"></i> تحذير</span></td><td><span class="badge badge-success">مقروء</span></td><td>2026-04-01</td><td class="table-actions"><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>2</td><td>أحمد محمد</td><td><strong>نتيجة الامتحان</strong></td><td>لقد حصلت على 85% في امتحان الكيمياء</td><td><span class="badge badge-success"><i class="fas fa-check-circle"></i> نجاح</span></td><td><span class="badge badge-success">مقروء</span></td><td>2026-04-01</td><td class="table-actions"><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
                <tr><td>3</td><td>فاطمة حسن</td><td><strong>تجديد الاشتراك</strong></td><td>اشتراكك في كورس الرياضيات على وشك الانتهاء</td><td><span class="badge badge-info"><i class="fas fa-info-circle"></i> معلومة</span></td><td><span class="badge badge-secondary">غير مقروء</span></td><td>2026-03-31</td><td class="table-actions"><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
