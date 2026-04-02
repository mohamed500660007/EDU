@extends('layouts.admin')
@section('title', 'إضافة كورس جديد')
@section('page-title', 'إضافة كورس جديد')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}">الكورسات</a></li>
    <li class="breadcrumb-item active">إضافة جديد</li>
@endsection
@section('content')
<div class="row"><div class="col-md-8">
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-plus-circle"></i> بيانات الكورس</h3></div>
        <form action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="subject_id">المادة <span class="text-danger">*</span></label>
                        <select class="form-control custom-select" id="subject_id" name="subject_id" required>
                            <option value="">اختر المادة...</option><option value="1">الرياضيات - الأول الثانوي</option><option value="2">الفيزياء - الثاني الثانوي</option><option value="3">الكيمياء - الثاني الثانوي</option>
                        </select></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="teacher_id">المدرس <span class="text-danger">*</span></label>
                        <select class="form-control custom-select" id="teacher_id" name="teacher_id" required>
                            <option value="">اختر المدرس...</option><option value="1">أ. أحمد محمد</option><option value="2">أ. محمد سعيد</option>
                        </select></div></div>
                </div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="name">اسم الكورس <span class="text-danger">*</span></label><input type="text" class="form-control" id="name" name="name" placeholder="مثال: الرياضيات - المراجعة الشاملة" required></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="slug">الرمز (Slug) <span class="text-danger">*</span></label><input type="text" class="form-control" id="slug" name="slug" placeholder="math-review" required></div></div>
                </div>
                <div class="form-group"><label for="description">الوصف</label><textarea class="form-control" id="description" name="description" rows="3" placeholder="وصف الكورس..."></textarea></div>
                <div class="row">
                    <div class="col-md-4"><div class="form-group"><label for="type">نوع الكورس <span class="text-danger">*</span></label>
                        <select class="form-control custom-select" id="type" name="type" required>
                            <option value="basic">أساسي</option><option value="revision">مراجعة</option><option value="intensive">تكثيف</option>
                        </select></div></div>
                    <div class="col-md-4"><div class="form-group"><label for="price">السعر (ج.م) <span class="text-danger">*</span></label><input type="number" class="form-control" id="price" name="price" value="0" min="0" step="0.01" required></div></div>
                    <div class="col-md-4"><div class="form-group"><label for="duration_days">المدة (أيام)</label><input type="number" class="form-control" id="duration_days" name="duration_days" value="30" min="1"></div></div>
                </div>
                <div class="form-group"><label for="thumbnail">صورة الكورس</label>
                    <div class="custom-file"><input type="file" class="custom-file-input" id="thumbnail" name="thumbnail" accept="image/*"><label class="custom-file-label" for="thumbnail">اختر صورة...</label></div>
                </div>
                <div class="form-group"><div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="is_active" name="is_active" checked><label class="custom-control-label" for="is_active">نشط</label></div></div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ الكورس</button>
                <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> إلغاء</a>
            </div>
        </form>
    </div>
</div>
<div class="col-md-4">
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-info-circle"></i> أنواع الكورسات</h3></div>
        <div class="card-body">
            <div class="callout callout-success"><h5><span class="badge badge-success">أساسي</span></h5><p>كورس شرح المنهج كامل من البداية</p></div>
            <div class="callout callout-primary"><h5><span class="badge badge-primary">مراجعة</span></h5><p>مراجعة شاملة على المنهج</p></div>
            <div class="callout callout-danger"><h5><span class="badge badge-danger">تكثيف</span></h5><p>تكثيف سريع قبل الامتحانات</p></div>
        </div>
    </div>
</div></div>
@endsection
