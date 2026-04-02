@extends('layouts.admin')
@section('title', 'الإعدادات العامة')
@section('page-title', 'الإعدادات العامة')
@section('breadcrumb')<li class="breadcrumb-item">الإعدادات</li><li class="breadcrumb-item active">عامة</li>@endsection
@section('content')
<div class="row"><div class="col-md-8">
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-cog"></i> الإعدادات العامة</h3></div>
        <form action="{{ route('admin.settings.updateGeneral') }}" method="POST" enctype="multipart/form-data">@csrf
            <div class="card-body">
                <h5 class="mb-3" style="color:#4e73df;font-weight:700;"><i class="fas fa-info-circle"></i> معلومات المنصة</h5>
                <div class="form-group"><label for="site_name">اسم المنصة</label><input type="text" class="form-control" id="site_name" name="site_name" value="المنصة التعليمية"></div>
                <div class="form-group"><label for="site_description">وصف المنصة</label><textarea class="form-control" id="site_description" name="site_description" rows="3">منصة تعليمية متكاملة للطلاب في المراحل الدراسية المختلفة</textarea></div>
                <div class="form-group"><label for="site_logo">شعار المنصة</label><div class="custom-file"><input type="file" class="custom-file-input" id="site_logo" name="site_logo" accept="image/*"><label class="custom-file-label" for="site_logo">اختر شعار...</label></div></div>
                <hr>
                <h5 class="mb-3" style="color:#4e73df;font-weight:700;"><i class="fas fa-envelope"></i> معلومات التواصل</h5>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="contact_email">البريد الإلكتروني</label><input type="email" class="form-control" id="contact_email" name="contact_email" value="info@teacher-platform.com"></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="contact_phone">رقم الهاتف</label><input type="text" class="form-control" id="contact_phone" name="contact_phone" value="01012345678"></div></div>
                </div>
                <div class="form-group"><label for="address">العنوان</label><input type="text" class="form-control" id="address" name="address" value="القاهرة، مصر"></div>
                <hr>
                <h5 class="mb-3" style="color:#4e73df;font-weight:700;"><i class="fas fa-share-alt"></i> روابط التواصل الاجتماعي</h5>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="facebook"><i class="fab fa-facebook text-primary"></i> فيسبوك</label><input type="url" class="form-control" id="facebook" name="facebook" placeholder="https://facebook.com/..."></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="youtube"><i class="fab fa-youtube text-danger"></i> يوتيوب</label><input type="url" class="form-control" id="youtube" name="youtube" placeholder="https://youtube.com/..."></div></div>
                </div>
                <hr>
                <h5 class="mb-3" style="color:#4e73df;font-weight:700;"><i class="fas fa-palette"></i> إعدادات العرض</h5>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="primary_color">اللون الرئيسي</label><input type="color" class="form-control" id="primary_color" name="primary_color" value="#4e73df" style="height:40px;"></div></div>
                    <div class="col-md-6"><div class="form-group"><label>وضع الصيانة</label><div class="custom-control custom-switch mt-2"><input type="checkbox" class="custom-control-input" id="maintenance_mode" name="maintenance_mode"><label class="custom-control-label" for="maintenance_mode">تفعيل وضع الصيانة</label></div></div></div>
                </div>
            </div>
            <div class="card-footer"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ الإعدادات</button></div>
        </form>
    </div>
</div></div>
@endsection
