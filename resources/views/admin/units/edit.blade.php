@extends('layouts.admin')
@section('title', 'تعديل الوحدة')
@section('page-title', 'تعديل الوحدة')

@section('breadcrumb')
    <li class="breadcrumb-item">المحتوى التعليمي</li>
    <li class="breadcrumb-item"><a href="{{ route('admin.units.index') }}">الوحدات</a></li>
    <li class="breadcrumb-item active">تعديل</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <form action="{{ route('admin.units.update', $unit->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card card-premium shadow-sm border-0">
                <div class="card-header glass-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">تعديل الوحدة: {{ $unit->name }}</h6>
                </div>
                <div class="card-body form-premium">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">الدورة التابعة لها</label>
                        <select name="course_id" class="form-control select2" required>
                            <option value="">اختر الدورة...</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ old('course_id', $unit->course_id) == $course->id ? 'selected' : '' }}>
                                    {{ $course->name }} ({{ $course->subject->name ?? '' }})
                                </option>
                            @endforeach
                        </select>
                        @error('course_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">اسم الوحدة</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $unit->name) }}" required>
                        @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">الترتيب</label>
                        <input type="number" name="order_index" class="form-control" value="{{ old('order_index', $unit->order_index) }}" required>
                        @error('order_index') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">وصف الوحدة</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $unit->description) }}</textarea>
                        @error('description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="card-footer bg-white border-0 py-4 d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary btn-lg shadow-sm px-5" style="border-radius: 12px; font-weight: 600;">تحديث الوحدة</button>
                    <a href="{{ route('admin.units.index') }}" class="btn btn-light btn-lg px-5 border" style="border-radius: 12px;">إلغاء</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
