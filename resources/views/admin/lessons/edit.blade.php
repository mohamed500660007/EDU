@extends('layouts.admin')
@section('title', 'تعديل الدرس')
@section('page-title', 'تعديل الدرس')

@section('breadcrumb')
    <li class="breadcrumb-item">المحتوى التعليمي</li>
    <li class="breadcrumb-item"><a href="{{ route('admin.lessons.index') }}">الدروس</a></li>
    <li class="breadcrumb-item active">تعديل</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-10 mx-auto">
        <form action="{{ route('admin.lessons.update', $lesson->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card card-premium shadow-sm border-0">
                <div class="card-header glass-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">تعديل الدرس: {{ $lesson->title }}</h6>
                </div>
                <div class="card-body form-premium">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">الوحدة التعليمية</label>
                            <select name="unit_id" class="form-control select2" required>
                                <option value="">اختر الوحدة...</option>
                                @foreach($units as $unit)
                                    <option value="{{ $unit->id }}" {{ old('unit_id', $lesson->unit_id) == $unit->id ? 'selected' : '' }}>
                                        {{ $unit->name }} (دورة: {{ $unit->course->name ?? 'N/A' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('unit_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">عنوان الدرس</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $lesson->title) }}" required>
                            @error('title') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label font-weight-bold">رابط الفيديو (YouTube/Vimeo)</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fab fa-youtube"></i></span>
                                </div>
                                <input type="url" name="video_url" class="form-control" value="{{ old('video_url', $lesson->video_url) }}" placeholder="https://youtube.com/...">
                            </div>
                            @error('video_url') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label font-weight-bold">مدة الفيديو (دقيقة:ثانية)</label>
                            <input type="text" name="video_duration" class="form-control" value="{{ old('video_duration', $lesson->video_duration) }}" placeholder="12:30">
                            @error('video_duration') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">ملف الـ PDF المرفق</label>
                            <div class="custom-file">
                                <input type="file" name="pdf_file" class="custom-file-input" id="pdfFile">
                                <label class="custom-file-label" for="pdfFile">{{ $lesson->pdf_file ? basename($lesson->pdf_file) : 'اختر الملف...' }}</label>
                            </div>
                            @if($lesson->pdf_file)
                                <small class="text-info d-block mt-1"><i class="fas fa-file-pdf"></i> ملف موجود حالياً</small>
                            @endif
                            @error('pdf_file') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label font-weight-bold">الترتيب</label>
                            <input type="number" name="order_index" class="form-control" value="{{ old('order_index', $lesson->order_index) }}" required>
                            @error('order_index') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3 mb-3 d-flex align-items-center pt-4 mt-2">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="is_free" class="custom-control-input" id="isFree" value="1" {{ old('is_free', $lesson->is_free) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="isFree">درس مجاني (تجريبي)</label>
                            </div>
                            @error('is_free') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                             <label class="form-label font-weight-bold mb-0">وصف الدرس</label>
                             <button type="button" class="btn btn-sm btn-outline-info" id="btnPreviewDescription">
                                 <i class="fas fa-eye"></i> معاينة الوصف
                             </button>
                        </div>
                        <textarea name="description" id="description" class="form-control summernote">{{ old('description', $lesson->description) }}</textarea>
                        @error('description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="card-footer bg-white border-0 py-4 d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary btn-lg shadow-sm px-5" style="border-radius: 12px; font-weight: 600;">تحديث الدرس</button>
                    <a href="{{ route('admin.lessons.index') }}" class="btn btn-light btn-lg px-5 border" style="border-radius: 12px;">إلغاء</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-header bg-light">
                <h5 class="modal-title font-weight-bold">معاينة وصف الدرس</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4" id="previewContent">
                <!-- Content injected via JS -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
<style>
    .note-editor.note-frame {
        border-radius: 10px;
        border: 1px solid #eef2f7 !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
<script>
    $('#pdfFile').on('change', function() {
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });

    $(document).ready(function() {
        // Initialize Summernote
        $('.summernote').summernote({
            height: 250,
            tabsize: 2,
            lang: 'ar-AR',
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });

        // Preview Description
        $('#btnPreviewDescription').click(function() {
            var content = $('.summernote').summernote('code');
            $('#previewContent').html(content);
            $('#previewModal').modal('show');
        });
    });
</script>
@endpush
