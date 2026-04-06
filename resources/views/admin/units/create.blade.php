@extends('layouts.admin')
@section('title', 'إضافة وحدة جديدة')
@section('page-title', 'إضافة وحدة جديدة')

@section('breadcrumb')
    <li class="breadcrumb-item">المحتوى التعليمي</li>
    <li class="breadcrumb-item"><a href="{{ route('admin.units.index') }}">الوحدات</a></li>
    <li class="breadcrumb-item active">إضافة</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <form action="{{ route('admin.units.store') }}" method="POST">
            @csrf
            <div class="card card-premium shadow-sm border-0">
                <div class="card-header glass-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">إضافة وحدة تعليمية جديدة</h6>
                </div>
                <div class="card-body form-premium">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">الدورة التابعة لها</label>
                        <select name="course_id" class="form-control select2" required>
                            <option value="">اختر الدورة...</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->name }} ({{ $course->subject->name ?? '' }})
                                </option>
                            @endforeach
                        </select>
                        @error('course_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">اسم الوحدة</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="مثال: الوحدة الأولى: مقدمة في الرياضيات" required>
                        @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">الترتيب</label>
                        <input type="number" name="order_index" class="form-control" value="{{ old('order_index', 0) }}" required>
                        <small class="text-muted">ترتيب الوحدة داخل الدورة (0, 1, 2...)</small>
                        @error('order_index') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">وصف الوحدة</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                        @error('description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="card-footer bg-white border-0 py-4 d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary btn-lg shadow-sm px-5" style="border-radius: 12px; font-weight: 600;">حفظ الوحدة</button>
                    <a href="{{ route('admin.units.index') }}" class="btn btn-light btn-lg px-5 border" style="border-radius: 12px;">إلغاء</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
