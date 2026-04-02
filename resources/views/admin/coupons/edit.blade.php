@extends('layouts.admin')
@section('title', 'تعديل الكوبون')
@section('page-title', 'تعديل الكوبون')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.coupons.index') }}">الكوبونات</a></li><li class="breadcrumb-item active">تعديل</li>@endsection
@section('content')
<div class="row"><div class="col-md-8">
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-edit"></i> تعديل الكوبون</h3></div>
        <form action="#" method="POST">@csrf @method('PUT')
            <div class="card-body">
                <div class="form-group"><label for="code">كود الكوبون</label><input type="text" class="form-control" id="code" name="code" value="WELCOME50" required style="text-transform: uppercase;"></div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="type">النوع</label><select class="form-control custom-select" id="type" name="type"><option value="percentage" selected>نسبة مئوية</option><option value="fixed">مبلغ ثابت</option></select></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="value">القيمة</label><input type="number" class="form-control" id="value" name="value" value="50" min="0" step="0.01"></div></div>
                </div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="max_discount">الحد الأقصى للخصم</label><input type="number" class="form-control" id="max_discount" name="max_discount" value="100" min="0" step="0.01"></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="max_uses">الحد الأقصى للاستخدام</label><input type="number" class="form-control" id="max_uses" name="max_uses" value="50" min="1"></div></div>
                </div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="valid_from">صالح من</label><input type="date" class="form-control" id="valid_from" name="valid_from" value="2026-03-01"></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="valid_until">صالح حتى</label><input type="date" class="form-control" id="valid_until" name="valid_until" value="2026-06-30"></div></div>
                </div>
                <div class="form-group"><div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="is_active" name="is_active" checked><label class="custom-control-label" for="is_active">نشط</label></div></div>
                <div class="callout callout-info"><p><strong>عدد مرات الاستخدام:</strong> 12 من 50</p></div>
            </div>
            <div class="card-footer"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التغييرات</button><a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> إلغاء</a></div>
        </form>
    </div>
</div></div>
@endsection
