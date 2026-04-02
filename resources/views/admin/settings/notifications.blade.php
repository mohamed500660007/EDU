@extends('layouts.admin')
@section('title', 'إعدادات الإشعارات')
@section('page-title', 'إعدادات الإشعارات')
@section('breadcrumb')<li class="breadcrumb-item">الإعدادات</li><li class="breadcrumb-item active">الإشعارات</li>@endsection
@section('content')
<div class="row"><div class="col-md-8">
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-bell"></i> إعدادات الإشعارات</h3></div>
        <form action="{{ route('admin.settings.updateNotifications') }}" method="POST">@csrf
            <div class="card-body">
                <h5 class="mb-3" style="color:#4e73df;font-weight:700;"><i class="fas fa-envelope"></i> إشعارات البريد الإلكتروني</h5>
                <div class="form-group"><div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="email_new_student" name="email_new_student" checked><label class="custom-control-label" for="email_new_student">إشعار عند تسجيل طالب جديد</label></div></div>
                <div class="form-group"><div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="email_new_payment" name="email_new_payment" checked><label class="custom-control-label" for="email_new_payment">إشعار عند عملية دفع جديدة</label></div></div>
                <div class="form-group"><div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="email_exam_submitted" name="email_exam_submitted" checked><label class="custom-control-label" for="email_exam_submitted">إشعار عند تسليم امتحان</label></div></div>
                <div class="form-group"><div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="email_failed_payment" name="email_failed_payment" checked><label class="custom-control-label" for="email_failed_payment">إشعار عند فشل عملية دفع</label></div></div>
                <hr>
                <h5 class="mb-3" style="color:#4e73df;font-weight:700;"><i class="fas fa-desktop"></i> إشعارات النظام</h5>
                <div class="form-group"><div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="system_new_message" name="system_new_message" checked><label class="custom-control-label" for="system_new_message">إشعارات الرسائل الجديدة</label></div></div>
                <div class="form-group"><div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="system_subscription_expiry" name="system_subscription_expiry" checked><label class="custom-control-label" for="system_subscription_expiry">إشعار انتهاء صلاحية الاشتراك</label></div></div>
                <div class="form-group"><div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="system_ai_activity" name="system_ai_activity"><label class="custom-control-label" for="system_ai_activity">إشعارات نشاط الذكاء الاصطناعي</label></div></div>
            </div>
            <div class="card-footer"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ الإعدادات</button></div>
        </form>
    </div>
</div></div>
@endsection
