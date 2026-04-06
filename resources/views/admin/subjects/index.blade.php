@extends('layouts.admin')
@section('title', 'المواد الدراسية')
@section('page-title', 'المواد الدراسية')
@section('breadcrumb')
<li class="breadcrumb-item">الهيكل الدراسي</li>
<li class="breadcrumb-item active">المواد</li>
@endsection
@section('content')
<div class="row mb-3">
    <div class="col-12">
        <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> إضافة مادة جديدة
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title text-bold"><i class="fas fa-book"></i> قائمة المواد الدراسية</h3>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>المادة</th>
                        <th>الصف</th>
                        <th>المرحلة</th>
                        <th>الحالة</th>
                        <th style="width: 150px;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subjects as $subject)
                    <tr>
                        <td>{{ ($subjects->currentPage() - 1) * $subjects->perPage() + $loop->iteration }}</td>
                        <td>
                            <strong>{{ $subject->name }}</strong>
                            <br>
                            <small class="text-muted">{{ $subject->slug }}</small>
                        </td>
                        <td>{{ $subject->grade->name ?? 'N/A' }}</td>
                        <td>
                            @if($subject->grade && $subject->grade->stage)
                            <span class="badge badge-info">{{ $subject->grade->stage->name }}</span>
                            @else
                            <span class="badge badge-secondary">N/A</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <form action="{{ route('admin.subjects.toggle-status', $subject->id) }}" method="POST" id="toggle-form-{{ $subject->id }}">
                                @csrf
                                @method('PATCH')
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input status-toggle"
                                        id="statusSwitch{{ $subject->id }}"
                                        {{ $subject->is_active ? 'checked' : '' }}
                                        onchange="this.form.submit()">
                                    <label class="custom-control-label cursor-pointer" for="statusSwitch{{ $subject->id }}">
                                        @if($subject->is_active)
                                        <span class="text-success small">نشط</span>
                                        @else
                                        <span class="text-danger small">غير نشط</span>
                                        @endif
                                    </label>
                                </div>
                            </form>
                        </td>
                        <td class="table-actions">
                            <a href="{{ route('admin.subjects.edit', $subject->id) }}" class="btn btn-sm btn-info" title="تعديل">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.subjects.destroy', $subject->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('هل أنت متأكد من حذف هذه المادة؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="حذف">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <div class="text-muted">
                                <i class="fas fa-info-circle fa-2x mb-2"></i>
                                <p>لا توجد مواد دراسية مضافة حالياً.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($subjects->hasPages())
    <div class="card-footer clearfix">
        <div class="float-left">
            {{ $subjects->links() }}
        </div>
        <div class="float-right text-muted mt-2">
            عرض من {{ $subjects->firstItem() }} إلى {{ $subjects->lastItem() }} من إجمالي {{ $subjects->total() }} سجل
        </div>
    </div>
    @endif
</div>
@endsection