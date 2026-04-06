<div class="table-responsive">
    <table class="table table-premium mb-0">
        <thead>
            <tr>
                <th class="text-center" style="width: 60px">#</th>
                <th>المادة الدراسية</th>
                <th>المسار الدراسي</th>
                <th class="text-center">الدورات</th>
                <th class="text-center">الحالة</th>
                <th class="text-center">الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @php
                $gradeColors = [
                    'primary', 'success', 'info', 'warning', 'danger', 'purple'
                ];
            @endphp
            @forelse($subjects as $index => $subject)
                @php $color = $gradeColors[$subject->grade_id % count($gradeColors)]; @endphp
                <tr>
                    <td class="text-center text-muted small">{{ ($subjects->currentPage() - 1) * $subjects->perPage() + $loop->iteration }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="icon-circle-sm bg-soft-info text-info mr-2 shadow-none">
                                <i class="fas fa-book"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold text-dark">{{ $subject->name }}</div>
                                <code class="smallest text-muted">{{ $subject->slug }}</code>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column">
                            <span class="text-primary font-weight-bold small"><i class="fas fa-layer-group mr-1 small"></i> {{ $subject->grade->name ?? 'N/A' }}</span>
                            <span class="text-muted smallest">{{ $subject->grade->stage->name ?? '' }}</span>
                        </div>
                    </td>
                    <td class="text-center">
                        <span class="badge badge-soft-{{ $color }} px-3 py-1">{{ $subject->courses_count }} دورات</span>
                    </td>
                    <td class="text-center">
                        <form action="{{ route('admin.subjects.toggle-status', $subject->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input"
                                    id="statusSwitchSubject{{ $subject->id }}"
                                    {{ $subject->is_active ? 'checked' : '' }}
                                    onchange="this.form.submit()">
                                <label class="custom-control-label cursor-pointer font-weight-bold" for="statusSwitchSubject{{ $subject->id }}">
                                    @if($subject->is_active) <span class="text-success small">نشط</span> @else <span class="text-danger small">معطل</span> @endif
                                </label>
                            </div>
                        </form>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center align-items-center">
                            <a href="{{ route('admin.subjects.edit', $subject->id) }}" class="btn-action bg-soft-info mr-2" title="تعديل">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn-action bg-soft-danger btn-delete" 
                                    data-url="{{ route('admin.subjects.destroy', $subject->id) }}"
                                    data-id="{{ $subject->id }}" 
                                    data-name="{{ $subject->name }}" title="حذف">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-book mb-3 p-4 bg-light rounded-circle" style="font-size: 3rem; color: #d1d3e2;"></i>
                            <h5 class="text-gray-600">لا توجد مواد مطابقة للبحث</h5>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($subjects->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $subjects->links() }}
    </div>
@endif
