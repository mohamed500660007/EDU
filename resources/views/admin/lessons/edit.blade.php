@extends('layouts.admin')
@section('title', 'تعديل الدرس')
@section('page-title', 'تعديل الدرس')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.lessons.index') }}">الدروس</a></li><li class="breadcrumb-item active">تعديل</li>@endsection
@section('content')
<div class="row"><div class="col-md-8">
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-edit"></i> تعديل الدرس</h3></div>
        <form action="#" method="POST" enctype="multipart/form-data">@csrf @method('PUT')
            <div class="card-body">
                <div class="form-group"><label for="unit_id">الوحدة <span class="text-danger">*</span></label><select class="form-control custom-select" id="unit_id" name="unit_id" required><option value="1" selected>المعادلات الخطية</option></select></div>
                <div class="form-group"><label for="title">عنوان الدرس <span class="text-danger">*</span></label><input type="text" class="form-control" id="title" name="title" value="مقدمة في المعادلات" required></div>
                <div class="form-group"><label for="description">الوصف</label><textarea class="form-control" id="description" name="description" rows="3">درس تمهيدي عن المعادلات الخطية</textarea></div>
                <div class="row">
                    <div class="col-md-8"><div class="form-group"><label for="video_url">رابط الفيديو</label><input type="url" class="form-control" id="video_url" name="video_url" value="https://example.com/video1.mp4"></div></div>
                    <div class="col-md-4"><div class="form-group"><label for="video_duration">مدة الفيديو</label><input type="text" class="form-control" id="video_duration" name="video_duration" value="15:30"></div></div>
                </div>
                <div class="form-group"><label for="pdf_file">ملف PDF</label><div class="custom-file"><input type="file" class="custom-file-input" id="pdf_file" name="pdf_file" accept=".pdf"><label class="custom-file-label" for="pdf_file">تغيير الملف...</label></div><small class="form-text text-muted">الملف الحالي: lesson1.pdf</small></div>
                <div class="form-group"><label for="notes">ملاحظات</label><textarea class="form-control" id="notes" name="notes" rows="3">ملاحظات إضافية عن الدرس</textarea></div>
                <div class="row">
                    <div class="col-md-4"><div class="form-group"><label for="order_index">الترتيب</label><input type="number" class="form-control" id="order_index" name="order_index" value="1" min="0"></div></div>
                    <div class="col-md-4"><div class="form-group"><label>مجاني</label><div class="custom-control custom-switch mt-2"><input type="checkbox" class="custom-control-input" id="is_free" name="is_free" checked><label class="custom-control-label" for="is_free">مجاني</label></div></div></div>
                    <div class="col-md-4"><div class="form-group"><label>الحالة</label><div class="custom-control custom-switch mt-2"><input type="checkbox" class="custom-control-input" id="is_active" name="is_active" checked><label class="custom-control-label" for="is_active">نشط</label></div></div></div>
                </div>
            </div>
            <div class="card-footer"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التغييرات</button><a href="{{ route('admin.lessons.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> إلغاء</a></div>
        </form>
    </div>
</div></div>
@endsection
