@extends('layouts.admin')
@section('title', 'إضافة كوبون')
@section('page-title', 'إضافة كوبون جديد')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.coupons.index') }}">الكوبونات</a></li><li class="breadcrumb-item active">إضافة</li>@endsection
@section('content')
<div class="row"><div class="col-md-8">
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-plus-circle"></i> بيانات الكوبون</h3></div>
        <form action="{{ route('admin.coupons.store') }}" method="POST">@csrf
            <div class="card-body">
                <div class="form-group"><label for="code">كود الكوبون <span class="text-danger">*</span></label><input type="text" class="form-control" id="code" name="code" placeholder="مثال: WELCOME50" required style="text-transform: uppercase;"></div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="type">النوع <span class="text-danger">*</span></label><select class="form-control custom-select" id="type" name="type" required><option value="percentage">نسبة مئوية (%)</option><option value="fixed">مبلغ ثابت (ج.م)</option></select></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="value">القيمة <span class="text-danger">*</span></label><input type="number" class="form-control" id="value" name="value" min="0" step="0.01" required></div></div>
                </div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="max_discount">الحد الأقصى للخصم (ج.م)</label><input type="number" class="form-control" id="max_discount" name="max_discount" min="0" step="0.01" placeholder="اختياري"></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="max_uses">الحد الأقصى للاستخدام</label><input type="number" class="form-control" id="max_uses" name="max_uses" min="1" placeholder="اتركه فارغاً = غير محدود"></div></div>
                </div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="valid_from">صالح من <span class="text-danger">*</span></label><input type="date" class="form-control" id="valid_from" name="valid_from" required></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="valid_until">صالح حتى <span class="text-danger">*</span></label><input type="date" class="form-control" id="valid_until" name="valid_until" required></div></div>
                </div>
                <div class="form-group"><div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="is_active" name="is_active" checked><label class="custom-control-label" for="is_active">نشط</label></div></div>
            </div>
            <div class="card-footer"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ الكوبون</button><a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> إلغاء</a></div>
        </form>
    </div>
</div></div>
@endsection
