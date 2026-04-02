@extends('layouts.admin')
@section('title', 'إضافة مادة دراسية')
@section('page-title', 'إضافة مادة دراسية')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.subjects.index') }}">المواد</a></li>
    <li class="breadcrumb-item active">إضافة جديدة</li>
@endsection
@section('content')
<div class="row"><div class="col-md-8">
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-plus-circle"></i> بيانات المادة الدراسية</h3></div>
        <form action="{{ route('admin.subjects.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="form-group"><label for="grade_id">الصف الدراسي <span class="text-danger">*</span></label>
                    <select class="form-control custom-select" id="grade_id" name="grade_id" required>
                        <option value="">اختر الصف...</option>
                        <option value="1">الأول الابتدائي</option><option value="2">الثاني الابتدائي</option>
                        <option value="3">الأول الإعدادي</option><option value="4">الأول الثانوي</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="name">اسم المادة <span class="text-danger">*</span></label><input type="text" class="form-control" id="name" name="name" placeholder="مثال: الرياضيات" required></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="slug">الرمز (Slug) <span class="text-danger">*</span></label><input type="text" class="form-control" id="slug" name="slug" placeholder="math" required></div></div>
                </div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="icon">الأيقونة (CSS Class)</label><input type="text" class="form-control" id="icon" name="icon" placeholder="fas fa-calculator"></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="color">اللون</label><input type="color" class="form-control" id="color" name="color" value="#4e73df" style="height:38px;"></div></div>
                </div>
                <div class="form-group"><label for="description">الوصف</label><textarea class="form-control" id="description" name="description" rows="3" placeholder="وصف المادة..."></textarea></div>
                <div class="form-group"><div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="is_active" name="is_active" checked><label class="custom-control-label" for="is_active">نشط</label></div></div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ المادة</button>
                <a href="{{ route('admin.subjects.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> إلغاء</a>
            </div>
        </form>
    </div>
</div></div>
@endsection
