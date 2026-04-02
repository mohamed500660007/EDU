@extends('layouts.admin')
@section('title', 'إضافة صف دراسي')
@section('page-title', 'إضافة صف دراسي')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.grades.index') }}">الصفوف</a></li>
    <li class="breadcrumb-item active">إضافة جديد</li>
@endsection
@section('content')
<div class="row"><div class="col-md-8">
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-plus-circle"></i> بيانات الصف الدراسي</h3></div>
        <form action="{{ route('admin.grades.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="form-group">
                    <label for="stage_id">المرحلة الدراسية <span class="text-danger">*</span></label>
                    <select class="form-control custom-select" id="stage_id" name="stage_id" required>
                        <option value="">اختر المرحلة...</option>
                        <option value="1">المرحلة الابتدائية</option>
                        <option value="2">المرحلة الإعدادية</option>
                        <option value="3">المرحلة الثانوية</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">اسم الصف <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="مثال: الصف الأول" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="slug">الرمز (Slug) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="slug" name="slug" placeholder="مثال: grade-1-primary" required>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="description">الوصف</label>
                    <textarea class="form-control" id="description" name="description" rows="3" placeholder="وصف الصف الدراسي..."></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="order_index">الترتيب</label><input type="number" class="form-control" id="order_index" name="order_index" value="0" min="0"></div></div>
                    <div class="col-md-6"><div class="form-group"><label>الحالة</label><div class="custom-control custom-switch mt-2"><input type="checkbox" class="custom-control-input" id="is_active" name="is_active" checked><label class="custom-control-label" for="is_active">نشط</label></div></div></div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ الصف</button>
                <a href="{{ route('admin.grades.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> إلغاء</a>
            </div>
        </form>
    </div>
</div></div>
@endsection
