@extends('layouts.admin')
@section('title', 'تعديل المادة الدراسية')
@section('page-title', 'تعديل المادة الدراسية')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.subjects.index') }}">المواد</a></li>
    <li class="breadcrumb-item active">تعديل</li>
@endsection
@section('content')
<div class="row"><div class="col-md-8">
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-edit"></i> تعديل المادة الدراسية</h3></div>
        <form action="{{ route('admin.subjects.update', $subject->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h5><i class="icon fas fa-exclamation-triangle"></i> يرجى الانتباه!</h5>
                        <p class="mb-0">يرجى مراجعة الحقول المشار إليها باللون الأحمر أدناه ثم المحاولة مرة أخرى.</p>
                    </div>
                @endif
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="stage_id">المرحلة الدراسية <span class="text-danger">*</span></label>
                            <select class="form-control custom-select" id="stage_id" name="stage_id" required>
                                <option value="">اختر المرحلة...</option>
                                @foreach($stages as $stage)
                                    <option value="{{ $stage->id }}" {{ old('stage_id', $subject->grade->stage_id) == $stage->id ? 'selected' : '' }}>{{ $stage->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="grade_id">الصف الدراسي <span class="text-danger">*</span></label>
                            <select class="form-control custom-select @error('grade_id') is-invalid @enderror" id="grade_id" name="grade_id" required>
                                <option value="">اختر الصف...</option>
                                @foreach($grades as $grade)
                                    <option value="{{ $grade->id }}" {{ old('grade_id', $subject->grade_id) == $grade->id ? 'selected' : '' }}>{{ $grade->name }}</option>
                                @endforeach
                            </select>
                            @error('grade_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">اسم المادة <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $subject->name) }}" required>
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="slug">الرمز (Slug) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $subject->slug) }}" required>
                            @error('slug')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description">الوصف</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" placeholder="وصف المادة...">{{ old('description', $subject->description) }}</textarea>
                    @error('description')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="form-group">
                    <input type="hidden" name="is_active" value="0">
                    <div class="custom-control custom-switch mt-2">
                        <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', $subject->is_active) ? 'checked' : '' }}>
                        <label class="custom-control-label" for="is_active">نشط</label>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التغييرات</button>
                <a href="{{ route('admin.subjects.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> إلغاء</a>
            </div>
        </form>
    </div>
</div></div>

@push('scripts')
<script>
$(document).ready(function() {
    $('#stage_id').on('change', function() {
        var stageId = $(this).val();
        loadGrades(stageId);
    });

    function loadGrades(stageId, selectedGradeId = null) {
        var gradeSelect = $('#grade_id');
        gradeSelect.empty().append('<option value="">جاري التحميل...</option>').prop('disabled', true);
        
        if (stageId) {
            $.ajax({
                url: "{{ route('admin.subjects.index') }}/get-grades/" + stageId,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    gradeSelect.empty().append('<option value="">اختر الصف...</option>');
                    $.each(data, function(key, value) {
                        var selected = (selectedGradeId == value.id) ? 'selected' : '';
                        gradeSelect.append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
                    });
                    gradeSelect.prop('disabled', false);
                },
                error: function() {
                    gradeSelect.empty().append('<option value="">خطأ في تحميل البيانات</option>');
                }
            });
        } else {
            gradeSelect.empty().append('<option value="">اختر المرحلة أولاً...</option>').prop('disabled', true);
        }
    }
});
</script>
@endpush
@endsection
