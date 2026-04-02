@extends('layouts.admin')
@section('title', 'إرسال إشعار')
@section('page-title', 'إرسال إشعار جديد')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.notifications.index') }}">الإشعارات</a></li><li class="breadcrumb-item active">إرسال</li>@endsection
@section('content')
<div class="row"><div class="col-md-8">
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-paper-plane"></i> إرسال إشعار جديد</h3></div>
        <form action="{{ route('admin.notifications.store') }}" method="POST">@csrf
            <div class="card-body">
                <div class="form-group"><label for="recipient">المستلم <span class="text-danger">*</span></label>
                    <select class="form-control custom-select" id="recipient" name="recipient" required>
                        <option value="">اختر المستلم...</option>
                        <option value="all_students">جميع الطلاب</option>
                        <option value="all_teachers">جميع المدرسين</option>
                        <option value="all">الجميع</option>
                        <option value="specific">مستخدم محدد</option>
                    </select>
                </div>
                <div class="form-group"><label for="title">عنوان الإشعار <span class="text-danger">*</span></label><input type="text" class="form-control" id="title" name="title" placeholder="عنوان الإشعار..." required></div>
                <div class="form-group"><label for="message">الرسالة <span class="text-danger">*</span></label><textarea class="form-control" id="message" name="message" rows="4" placeholder="نص الرسالة..." required></textarea></div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="type">النوع</label>
                        <select class="form-control custom-select" id="type" name="type">
                            <option value="info">معلومة</option><option value="success">نجاح</option><option value="warning">تحذير</option><option value="error">خطأ</option>
                        </select></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="action_url">رابط الإجراء (اختياري)</label><input type="url" class="form-control" id="action_url" name="action_url" placeholder="https://..."></div></div>
                </div>
            </div>
            <div class="card-footer"><button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> إرسال الإشعار</button><a href="{{ route('admin.notifications.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> إلغاء</a></div>
        </form>
    </div>
</div></div>
@endsection
