<div class="table-responsive">
    <table class="table table-modern mb-0">
        <thead>
            <tr>
                <th class="text-center" style="width: 60px">#</th>
                <th>الصف الدراسي</th>
                <th>المرحلة</th>
                <th class="text-center">عدد المواد</th>
                <th class="text-center">الحالة</th>
                <th class="text-center">الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @php
                $stageColors = [
                    1 => 'primary',
                    2 => 'success',
                    3 => 'info',
                    4 => 'warning',
                    5 => 'danger',
                ];
            @endphp
            @forelse($grades as $grade)
                @php 
                    $color = $stageColors[$grade->stage_id] ?? 'purple'; 
                @endphp
                <tr>
                    <td class="text-center text-muted">{{ ($grades->currentPage() - 1) * $grades->perPage() + $loop->iteration }}</td>
                    <td>
                        <div class="font-weight-bold text-dark">{{ $grade->name }}</div>
                        <code class="smallest text-muted">{{ $grade->slug }}</code>
                    </td>
                    <td>
                        <span class="badge badge-soft-{{ $color }} px-3 py-2" style="font-size: 13px;">
                            <i class="fas fa-school mr-1"></i> {{ $grade->stage->name ?? 'N/A' }}
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="badge badge-light border px-3 py-1">{{ $grade->subjects_count }} مواد</span>
                    </td>
                    <td class="text-center">
                        <form action="{{ route('admin.grades.toggle-status', $grade->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input"
                                    id="statusSwitchGrade{{ $grade->id }}"
                                    {{ $grade->is_active ? 'checked' : '' }}
                                    onchange="this.form.submit()">
                                <label class="custom-control-label cursor-pointer font-weight-bold" for="statusSwitchGrade{{ $grade->id }}">
                                    @if($grade->is_active) <span class="text-success small">نشط</span> @else <span class="text-danger small">معطل</span> @endif
                                </label>
                            </div>
                        </form>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center align-items-center">
                            <a href="{{ route('admin.grades.edit', $grade->id) }}" class="btn-action bg-soft-info mr-2" title="تعديل">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn-action bg-soft-danger btn-delete" 
                                    data-url="{{ route('admin.grades.destroy', $grade->id) }}"
                                    data-name="{{ $grade->name }}" title="حذف">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-layer-group mb-3 p-4 bg-light rounded-circle" style="font-size: 3rem; color: #d1d3e2;"></i>
                            <h5 class="text-gray-600">لا توجد صفوف مطابقة للبحث</h5>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($grades->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $grades->links() }}
    </div>
@endif
