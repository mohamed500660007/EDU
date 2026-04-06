@extends('layouts.admin')
@section('title', 'إضافة صف دراسي')
@section('page-title', 'إضافة صف دراسي')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.grades.index') }}">الصفوف</a></li>
    <li class="breadcrumb-item active">إضافة جديد</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-plus-circle"></i> بيانات الصف الدراسي</h3>
                </div>
                <form action="{{ route('admin.grades.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                     
                        <div class="form-group">
                            <label for="stage_id">المرحلة الدراسية <span class="text-danger">*</span></label>
                            <select class="form-control custom-select @error('stage_id') is-invalid @enderror" id="stage_id" name="stage_id" required>
                                <option value="">اختر المرحلة...</option>
                                @foreach ($stages as $stage)
                                    <option value="{{ $stage->id }}" {{ old('stage_id') == $stage->id ? 'selected' : '' }}>{{ $stage->name }}</option>
                                @endforeach
                            </select>
                            @error('stage_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">اسم الصف <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                                        placeholder="مثال: الصف الأول" value="{{ old('name') }}" required>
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
                                    <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug"
                                        placeholder="مثال: grade-1-primary" value="{{ old('slug') }}" required>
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
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3"
                                placeholder="وصف الصف الدراسي...">{{ old('description') }}</textarea>
                            @error('description')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="order_index">الترتيب</label>
                                    <input type="number" class="form-control @error('order_index') is-invalid @enderror" id="order_index" name="order_index" value="{{ old('order_index', 0) }}" min="0">
                                    @error('order_index')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>الحالة</label>

                                    <!-- القيمة الافتراضية 0 -->
                                    <input type="hidden" name="is_active" value="0">

                                    <div class="custom-control custom-switch mt-2">
                                        <input type="checkbox" class="custom-control-input" id="is_active" name="is_active"
                                            value="1" checked>

                                        <label class="custom-control-label" for="is_active">نشط</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ الصف</button>
                        <a href="{{ route('admin.grades.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i>
                            إلغاء</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection