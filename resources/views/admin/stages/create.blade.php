@extends('layouts.admin')

@section('title', 'إضافة مرحلة دراسية')
@section('page-title', 'إضافة مرحلة دراسية')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.stages.index') }}">المراحل</a></li>
    <li class="breadcrumb-item active">إضافة جديدة</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-plus-circle"></i> بيانات المرحلة الدراسية</h3>
            </div>
            <form action="{{ route('admin.stages.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="name">اسم المرحلة <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="مثال: المرحلة الابتدائية" required>
                    </div>
                    <div class="form-group">
                        <label for="slug">الرمز (Slug) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="slug" name="slug" placeholder="مثال: primary" required>
                        <small class="form-text text-muted">رمز فريد يستخدم في الروابط (بالإنجليزية)</small>
                    </div>
                    <div class="form-group">
                        <label for="description">الوصف</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="وصف المرحلة الدراسية..."></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="order_index">الترتيب</label>
                                <input type="number" class="form-control" id="order_index" name="order_index" value="0" min="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>الحالة</label>
                                <div class="custom-control custom-switch mt-2">
                                    <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" checked>
                                    <label class="custom-control-label" for="is_active">نشط</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ المرحلة</button>
                    <a href="{{ route('admin.stages.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> إلغاء</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
