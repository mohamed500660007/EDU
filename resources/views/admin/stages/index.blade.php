@extends('layouts.admin')

@section('title', 'المراحل الدراسية')
@section('page-title', 'المراحل الدراسية')
@section('breadcrumb')
<li class="breadcrumb-item">الهيكل الدراسي</li>
<li class="breadcrumb-item active">المراحل</li>
@endsection

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <a href="{{ route('admin.stages.create') }}" class="btn btn-primary" id="btn-add-stage">
            <i class="fas fa-plus"></i> إضافة مرحلة جديدة
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-school"></i> المراحل الدراسية</h3>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped">
            <thead>
                <tr>
                    <th style="width: 10px">#</th>
                    <th>اسم المرحلة</th>
                    <th>الرمز (Slug)</th>
                    <th>الوصف</th>
                    <th>عدد الصفوف</th>
                    <th>الترتيب</th>
                    <th>الحالة</th>
                    <th style="width: 150px">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stages as $stage)
                <tr>
                    <td>{{ ($stages->currentPage() - 1) * $stages->perPage() + $loop->iteration }}</td>
                    <td><strong>{{ $stage->name }}</strong></td>
                    <td><code>{{ $stage->slug }}</code></td>
                    <td>{{ Str::limit($stage->description, 50) }}</td>
                    <td><span class="badge badge-info">{{ $stage->grades_count }}</span></td>
                    <td>{{ $stage->order }}</td>
                    <td class="text-center">
                        <form action="{{ route('admin.stages.toggle-status', $stage->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input"
                                    id="statusSwitchStage{{ $stage->id }}"
                                    {{ $stage->is_active ? 'checked' : '' }}
                                    onchange="this.form.submit()">
                                <label class="custom-control-label cursor-pointer" for="statusSwitchStage{{ $stage->id }}">
                                    @if($stage->is_active)
                                    <span class="text-success small">نشط</span>
                                    @else
                                    <span class="text-danger small">غير نشط</span>
                                    @endif
                                </label>
                            </div>
                        </form>
                    </td>
                    <td class="table-actions">
                        <a href="{{ route('admin.stages.edit', $stage->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.stages.destroy', $stage->id) }}" method="POST" class="d-inline" id="delete-form-{{ $stage->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="{{ $stage->id }}"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">لا توجد مراحل دراسية مضافة حتى الآن.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($stages->hasPages())
    <div class="card-footer clearfix">
        <div class="float-left">
            {{ $stages->links() }}
        </div>
        <div class="float-right text-muted mt-2">
            عرض من {{ $stages->firstItem() }} إلى {{ $stages->lastItem() }} من إجمالي {{ $stages->total() }} سجل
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