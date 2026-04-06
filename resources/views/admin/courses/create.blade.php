@extends('layouts.admin')
@section('title', 'إضافة دورة جديدة')
@section('page-title', 'إضافة دورة جديدة')

@section('breadcrumb')
    <li class="breadcrumb-item">المحتوى التعليمي</li>
    <li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}">الدورات</a></li>
    <li class="breadcrumb-item active">إضافة</li>
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <h5><i class="icon fas fa-check-circle"></i> نجاح!</h5>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <h5><i class="icon fas fa-ban"></i> خطأ!</h5>
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <h5><i class="icon fas fa-ban"></i> خطأ في البيانات!</h5>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">
    <div class="col-md-10 mx-auto">
        <form action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card card-premium shadow-sm border-0">
                <div class="card-header glass-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">إضافة دورة تعليمية جديدة</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-4">
                            <label class="d-block text-muted small mb-2">صورة الغلاف (Thumbnail)</label>
                            <div class="image-upload-wrapper mx-auto mb-2 icon-box-128 shadow-sm">
                                <img id="previewImage" src="" alt="" style="display: none; width: 100%; height: 100%; object-fit: cover; border-radius: 12px;">
                                <i id="uploadIcon" class="fas fa-camera fa-2x text-muted"></i>
                                <input type="file" name="thumbnail" onchange="previewFile(this)">
                            </div>
                            <small class="text-muted">انقر فوق الصورة لتغييرها</small>
                            @error('thumbnail') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label font-weight-bold">اسم الدورة</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                                    @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label font-weight-bold">المرحلة الدراسية</label>
                                    <select name="stage_id" id="stage_id" class="form-control" required>
                                        <option value="">اختر المرحلة...</option>
                                        @foreach($stages as $stage)
                                            <option value="{{ $stage->id }}" {{ old('stage_id') == $stage->id ? 'selected' : '' }}>
                                                {{ $stage->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('stage_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label font-weight-bold">الصف الدراسي</label>
                                    <select name="grade_id" id="grade_id" class="form-control" required disabled>
                                        <option value="">اختر المرحلة أولاً...</option>
                                    </select>
                                    @error('grade_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label font-weight-bold">المادة الدراسية</label>
                                    <select name="subject_id" id="subject_id" class="form-control" required disabled>
                                        <option value="">اختر الصف أولاً...</option>
                                    </select>
                                    @error('subject_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                         
                                <div class="col-md-6 mb-3">
                                    <label class="form-label font-weight-bold">نوع الدورة</label>
                                    <select name="type" class="form-control" required>
                                        <option value="basic" {{ old('type') == 'basic' ? 'selected' : '' }}>شرح أساسي</option>
                                        <option value="revision" {{ old('type') == 'revision' ? 'selected' : '' }}>مراجعة نهائية</option>
                                        <option value="intensive" {{ old('type') == 'intensive' ? 'selected' : '' }}>مكثف</option>
                                    </select>
                                    @error('type') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label font-weight-bold">السعر (ج.م)</label>
                                    <input type="number" name="price" class="form-control" value="{{ old('price', 0) }}" step="0.01" required>
                                    @error('price') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label font-weight-bold">المدة باليوم (مدة الاشتراك)</label>
                                    <input type="number" name="duration_days" class="form-control" value="{{ old('duration_days', 30) }}" required>
                                    @error('duration_days') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">وصف الدورة</label>
                        <div class="description-preview-box p-3 border rounded mb-2 bg-light" id="previewDescriptionBox" style="min-height: 100px; max-height: 200px; overflow-y: auto;">
                            {!! old('description') ?: '<span class="text-muted small">لا يوجد وصف مضاف حالياً. انقر على الزر لإضافة وصف.</span>' !!}
                        </div>
                        <input type="hidden" name="description" id="hiddenDescription" value="{{ old('description') }}">
                        
                        <div class="d-flex justify-content-between align-items-center mt-2">
                             <div>
                                 <button type="button" class="btn btn-sm btn-primary shadow-sm px-4" id="btnEditDescription" style="border-radius: 8px;">
                                     <i class="fas fa-edit"></i> كتابة الوصف (نافذة منبثقة)
                                 </button>
                                 <button type="button" class="btn btn-sm btn-outline-purple mr-2" id="btnAiGenerate">
                                     <i class="fas fa-robot"></i> توليد بالذكاء الاصطناعي
                                 </button>
                             </div>
                        </div>
                        @error('description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="card-footer bg-white border-0 py-4 d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary btn-lg shadow-sm px-5" style="border-radius: 12px; font-weight: 600;">حفظ الدورة</button>
                    <a href="{{ route('admin.courses.index') }}" class="btn btn-light btn-lg px-5 border" style="border-radius: 12px;">إلغاء</a>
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
                <h5 class="modal-title font-weight-bold text-primary"><i class="fas fa-pen-nib"></i> كتابة وصف الدورة</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <div id="modalSummernote"></div>
            </div>
            <div class="modal-footer bg-light p-3">
                <button type="button" class="btn btn-secondary px-4" data-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-primary px-5 shadow-sm" id="btnSaveModalDescription" style="font-weight: 600;">حفظ ونشر</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
<style>
    .image-upload-wrapper {
        width: 200px;
        height: 150px;
        background: #f8f9fc;
        border: 2px dashed #d1d3e2;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .image-upload-wrapper:hover {
        background: #f1f3f9;
        border-color: #4e73df;
    }
    .image-upload-wrapper input[type="file"] {
        position: absolute;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }
    .note-editor.note-frame {
        border-radius: 10px;
        border: 1px solid #eef2f7 !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
<script>
    function previewFile(input) {
        var preview = document.getElementById('previewImage');
        var icon = document.getElementById('uploadIcon');
        var reader = new FileReader();

        reader.onloadend = function () {
            preview.src = reader.result;
            preview.style.display = 'block';
            icon.style.display = 'none';
        }

        if (input.files && input.files[0]) {
            reader.readAsDataURL(input.files[0]);
        }
    }

    $(document).ready(function() {
        // Initialize Summernote in Modal
        $('#modalSummernote').summernote({
            height: 400,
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

        // Open Modal with current content
        $('#btnEditDescription').click(function() {
            var currentContent = $('#hiddenDescription').val();
            $('#modalSummernote').summernote('code', currentContent);
            $('#descriptionModal').modal('show');
        });

        // Save from Modal back to hidden field and preview
        $('#btnSaveModalDescription').click(function() {
            var content = $('#modalSummernote').summernote('code');
            $('#hiddenDescription').val(content);
            
            if (content.trim() == '' || content == '<p><br></p>') {
                $('#previewDescriptionBox').html('<span class="text-muted small">لا يوجد وصف مضاف حالياً. انقر على الزر لإضافة وصف.</span>');
            } else {
                $('#previewDescriptionBox').html(content);
            }
            
            $('#descriptionModal').modal('hide');
            
            Toast.fire({
                icon: 'success',
                title: 'تم تحديث وصف الدورة محلياً، لا تنسى حفظ البيانات النهائية'
            });
        });

        // Cascading Dropdowns
        $('#stage_id').change(function() {
            var stageId = $(this).val();
            $('#grade_id').html('<option value="">اختر المرحلة أولاً...</option>').prop('disabled', true);
            $('#subject_id').html('<option value="">اختر الصف أولاً...</option>').prop('disabled', true);
            
            if (stageId) {
                $.ajax({
                    url: '/admin/grades/by-stage/' + stageId,
                    type: 'GET',
                    success: function(response) {
                        if (response.success) {
                            $('#grade_id').html('<option value="">اختر الصف...</option>');
                            $.each(response.grades, function(key, grade) {
                                $('#grade_id').append('<option value="' + grade.id + '">' + grade.name + '</option>');
                            });
                            $('#grade_id').prop('disabled', false);
                        }
                    }
                });
            }
        });

        $('#grade_id').change(function() {
            var gradeId = $(this).val();
            $('#subject_id').html('<option value="">اختر الصف أولاً...</option>').prop('disabled', true);
            
            if (gradeId) {
                $.ajax({
                    url: '/admin/subjects/by-grade/' + gradeId,
                    type: 'GET',
                    success: function(response) {
                        if (response.success) {
                            $('#subject_id').html('<option value="">اختر المادة...</option>');
                            $.each(response.subjects, function(key, subject) {
                                $('#subject_id').append('<option value="' + subject.id + '">' + subject.name + '</option>');
                            });
                            $('#subject_id').prop('disabled', false);
                        }
                    }
                });
            }
        });
    });
</script>
@endpush
