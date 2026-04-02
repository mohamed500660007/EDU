@extends('layouts.admin')
@section('title', 'تعديل الكورس')
@section('page-title', 'تعديل الكورس')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}">الكورسات</a></li>
    <li class="breadcrumb-item active">تعديل</li>
@endsection
@section('content')
<div class="row"><div class="col-md-8">
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-edit"></i> تعديل الكورس</h3></div>
        <form action="#" method="POST" enctype="multipart/form-data">@csrf @method('PUT')
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="subject_id">المادة <span class="text-danger">*</span></label><select class="form-control custom-select" id="subject_id" name="subject_id" required><option value="1" selected>الرياضيات - الأول الثانوي</option></select></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="teacher_id">المدرس <span class="text-danger">*</span></label><select class="form-control custom-select" id="teacher_id" name="teacher_id" required><option value="1" selected>أ. أحمد محمد</option></select></div></div>
                </div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="name">اسم الكورس <span class="text-danger">*</span></label><input type="text" class="form-control" id="name" name="name" value="الرياضيات - المراجعة الشاملة" required></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="slug">الرمز <span class="text-danger">*</span></label><input type="text" class="form-control" id="slug" name="slug" value="math-review" required></div></div>
                </div>
                <div class="form-group"><label for="description">الوصف</label><textarea class="form-control" id="description" name="description" rows="3">كورس مراجعة شاملة لمادة الرياضيات</textarea></div>
                <div class="row">
                    <div class="col-md-4"><div class="form-group"><label for="type">النوع</label><select class="form-control custom-select" id="type" name="type"><option value="basic">أساسي</option><option value="revision" selected>مراجعة</option><option value="intensive">تكثيف</option></select></div></div>
                    <div class="col-md-4"><div class="form-group"><label for="price">السعر (ج.م)</label><input type="number" class="form-control" id="price" name="price" value="150" min="0" step="0.01"></div></div>
                    <div class="col-md-4"><div class="form-group"><label for="duration_days">المدة (أيام)</label><input type="number" class="form-control" id="duration_days" name="duration_days" value="30" min="1"></div></div>
                </div>
                <div class="form-group"><label for="thumbnail">صورة الكورس</label><div class="custom-file"><input type="file" class="custom-file-input" id="thumbnail" name="thumbnail" accept="image/*"><label class="custom-file-label" for="thumbnail">تغيير الصورة...</label></div></div>
                <div class="form-group"><div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="is_active" name="is_active" checked><label class="custom-control-label" for="is_active">نشط</label></div></div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التغييرات</button>
                <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> إلغاء</a>
            </div>
        </form>
    </div>
</div></div>
@endsection
