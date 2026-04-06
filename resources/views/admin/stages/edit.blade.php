@extends('layouts.admin')

@section('title', 'تعديل المرحلة الدراسية')
@section('page-title', 'تعديل المرحلة الدراسية')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.stages.index') }}">المراحل</a></li>
<li class="breadcrumb-item active">تعديل</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-edit"></i> تعديل المرحلة الدراسية</h3>
            </div>
            <form action="{{ route('admin.stages.update', $stage->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="form-group">
                        <label for="name">اسم المرحلة <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $stage->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="slug">الرمز (Slug) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="slug" name="slug" value="{{ old('slug', $stage->slug) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="description">الوصف</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $stage->description) }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="order">الترتيب</label>
                                <input type="number" class="form-control" id="order" name="order" value="{{ old('order', $stage->order) }}" min="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>الحالة</label>
                                <div class="custom-control custom-switch mt-2">
                                    <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', $stage->is_active) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_active">نشط</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التغييرات</button>
                    <a href="{{ route('admin.stages.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> إلغاء</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection