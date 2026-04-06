@extends('layouts.admin')
@section('title', 'إضافة درس جديد')
@section('page-title', 'إضافة درس جديد')

@section('breadcrumb')
    <li class="breadcrumb-item">المحتوى التعليمي</li>
    <li class="breadcrumb-item"><a href="{{ route('admin.lessons.index') }}">الدروس</a></li>
    <li class="breadcrumb-item active">إضافة</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-10 mx-auto">
        <form action="{{ route('admin.lessons.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card card-premium shadow-sm border-0">
                <div class="card-header glass-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">إضافة درس تعليمي جديد</h6>
                </div>
                <div class="card-body form-premium">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">الوحدة التعليمية</label>
                            <select name="unit_id" class="form-control select2" required>
                                <option value="">اختر الوحدة...</option>
                                @foreach($units as $unit)
                                    <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                                        {{ $unit->name }} (دورة: {{ $unit->course->name ?? 'N/A' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('unit_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">عنوان الدرس</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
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
                                <input type="url" name="video_url" class="form-control" value="{{ old('video_url') }}" placeholder="https://youtube.com/...">
                            </div>
                            @error('video_url') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label font-weight-bold">مدة الفيديو (دقيقة:ثانية)</label>
                            <input type="text" name="video_duration" class="form-control" value="{{ old('video_duration') }}" placeholder="12:30">
                            @error('video_duration') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">ملف الـ PDF المرفق</label>
                            <div class="custom-file">
                                <input type="file" name="pdf_file" class="custom-file-input" id="pdfFile">
                                <label class="custom-file-label" for="pdfFile">اختر الملف...</label>
                            </div>
                            @error('pdf_file') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label font-weight-bold">الترتيب</label>
                            <input type="number" name="order_index" class="form-control" value="{{ old('order_index', 0) }}" required>
                            @error('order_index') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3 mb-3 d-flex align-items-center pt-4 mt-2">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="is_free" class="custom-control-input" id="isFree" value="1" {{ old('is_free') ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="isFree">درس مجاني (تجريبي)</label>
                            </div>
                            @error('is_free') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">وصف الدرس</label>
                        <div class="description-preview-box p-3 border rounded mb-2 bg-light" id="previewDescriptionBox" style="min-height: 80px; max-height: 150px; overflow-y: auto;">
                            {!! old('description') ?: '<span class="text-muted small">لا يوجد وصف مضاف.</span>' !!}
                        </div>
                        <input type="hidden" name="description" id="hiddenDescription" value="{{ old('description') }}">
                        
                        <div class="mt-2">
                             <button type="button" class="btn btn-sm btn-primary shadow-sm px-4" id="btnEditDescription">
                                 <i class="fas fa-edit"></i> كتابة وصف الدرس (نافذة منبثقة)
                             </button>
                        </div>
                        @error('description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="card-footer bg-white border-0 py-4 d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary btn-lg shadow-sm px-5" style="border-radius: 12px; font-weight: 600;">حفظ الدرس</button>
                    <a href="{{ route('admin.lessons.index') }}" class="btn btn-light btn-lg px-5 border" style="border-radius: 12px;">إلغاء</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Description Editor Modal -->
<div class="modal fade" id="descriptionModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content shadow-lg" style="border-radius: 20px; border: none;">
            <div class="modal-header glass-header py-3 px-4">
                <h5 class="modal-title font-weight-bold text-primary"><i class="fas fa-pen-nib"></i> كتابة وصف الدرس</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <div id="modalSummernote"></div>
            </div>
            <div class="modal-footer bg-light p-3">
                <button type="button" class="btn btn-secondary px-4" data-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-primary px-5 shadow-sm" id="btnSaveModalDescription">حفظ</button>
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
        // Initialize Summernote in Modal
        $('#modalSummernote').summernote({
            height: 300,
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

        // Open Modal
        $('#btnEditDescription').click(function() {
            var currentContent = $('#hiddenDescription').val();
            $('#modalSummernote').summernote('code', currentContent);
            $('#descriptionModal').modal('show');
        });

        // Save from Modal
        $('#btnSaveModalDescription').click(function() {
            var content = $('#modalSummernote').summernote('code');
            $('#hiddenDescription').val(content);
            if (content.trim() == '' || content == '<p><br></p>') {
                $('#previewDescriptionBox').html('<span class="text-muted small">لا يوجد وصف مضاف.</span>');
            } else {
                $('#previewDescriptionBox').html(content);
            }
            $('#descriptionModal').modal('hide');
        });
    });
</script>
@endpush
