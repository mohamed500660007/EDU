@extends('layouts.admin')
@section('title', 'الصفوف الدراسية')
@section('page-title', 'الصفوف الدراسية')
@section('breadcrumb')
<li class="breadcrumb-item">الهيكل الدراسي</li>
<li class="breadcrumb-item active">الصفوف</li>
@endsection
@section('content')
<div class="row mb-3">
    <div class="col-12">
        <a href="{{ route('admin.grades.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> إضافة صف
            جديد</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-layer-group"></i> قائمة الصفوف الدراسية</h3>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الصف</th>
                        <th>المرحلة</th>
                        <th>الرمز</th>
                        <th>عدد المواد</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($grades as $grade)
                    <tr>
                        <td>{{ ($grades->currentPage() - 1) * $grades->perPage() + $loop->iteration }}</td>
                        <td>{{ $grade->name }}</td>
                        <td>{{ $grade->stage->name ?? 'N/A' }}</td>
                        <td>{{ $grade->slug }}</td>
                        <td><span class="badge badge-info">{{ $grade->subjects_count ?? 0 }}</span></td>
                        <td class="text-center">
                            <form action="{{ route('admin.grades.toggle-status', $grade->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input"
                                        id="statusSwitch{{ $grade->id }}"
                                        {{ $grade->is_active ? 'checked' : '' }}
                                        onchange="this.form.submit()">
                                    <label class="custom-control-label cursor-pointer" for="statusSwitch{{ $grade->id }}">
                                        @if($grade->is_active)
                                        <span class="text-success small">نشط</span>
                                        @else
                                        <span class="text-danger small">غير نشط</span>
                                        @endif
                                    </label>
                                </div>
                            </form>
                        </td>
                        <td class="table-actions">
                            <a href="{{ route('admin.grades.edit', $grade->id) }}" class="btn btn-sm btn-info" title="تعديل">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.grades.destroy', $grade->id) }}" method="POST" class="d-inline"
                                id="delete-form-{{ $grade->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="{{ $grade->id }}" title="حذف">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <div class="text-muted">
                                <i class="fas fa-info-circle fa-2x mb-2"></i>
                                <p>لا توجد صفوف دراسية مضافة حالياً.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($grades->hasPages())
    <div class="card-footer clearfix">
        <div class="float-left">
            {{ $grades->links() }}
        </div>
        <div class="float-right text-muted mt-2">
            عرض من {{ $grades->firstItem() }} إلى {{ $grades->lastItem() }} من إجمالي {{ $grades->total() }} سجل
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.btn-delete').on('click', function(e) {
            e.preventDefault();
            let id = $(this).data('id');

            Swal.fire({
                title: 'هل أنت متأكد؟',
                text: "لن تتمكن من استرجاع هذا السجل!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'نعم، احذفه!',
                cancelButtonText: 'إلغاء'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#delete-form-' + id).submit();
                }
            });
        });
    });
</script>
@endpush