<div class="table-responsive">
    <table class="table table-premium mb-0">
        <thead>
            <tr>
                <th class="text-center" style="width: 60px">#</th>
                <th>المرحلة الدراسية</th>
                <th>الترميز</th>
                <th class="text-center">عدد الصفوف</th>
                <th class="text-center">الترتيب</th>
                <th class="text-center">الحالة</th>
                <th class="text-center">الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @php
            $colors = ['primary', 'success', 'info', 'warning', 'danger', 'purple'];
            @endphp
            @forelse($stages as $index => $stage)
            @php $color = $colors[$index % count($colors)]; @endphp
            <tr>
                <td class="text-center text-muted">{{ ($stages->currentPage() - 1) * $stages->perPage() + $loop->iteration }}</td>
                <td>
                    <div class="d-flex align-items-center">
                        <div class="icon-circle-sm bg-soft-{{ $color }} text-{{ $color }} mr-2">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div>
                            <div class="font-weight-bold text-dark">{{ $stage->name }}</div>
                            <div class="text-muted smallest">{{ Str::limit($stage->description, 50) }}</div>
                        </div>
                    </div>
                </td>
                <td><code>{{ $stage->slug }}</code></td>
                <td class="text-center">
                    <span class="badge badge-soft-{{ $color }} px-3 py-1">{{ $stage->grades_count }} صفوف</span>
                </td>
                <td class="text-center font-weight-bold">{{ $stage->order }}</td>
                <td class="text-center">
                    <form action="{{ route('admin.stages.toggle-status', $stage->id) }}" method="POST" class="toggle-status-form">
                        @csrf
                        @method('PATCH')
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input"
                                id="statusSwitchStage{{ $stage->id }}"
                                {{ $stage->is_active ? 'checked' : '' }}
                                onchange="this.form.submit()">
                            <label class="custom-control-label cursor-pointer font-weight-bold" for="statusSwitchStage{{ $stage->id }}">
                                @if($stage->is_active) <span class="text-success small">نشط</span> @else <span class="text-danger small">معطل</span> @endif
                            </label>
                        </div>
                    </form>
                </td>
                <td class="text-center">
                    <div class="d-flex justify-content-center align-items-center">
                        <a href="{{ route('admin.stages.edit', $stage->id) }}" class="btn-action bg-soft-info mr-2" title="تعديل">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button type="button" class="btn-action bg-soft-danger btn-delete"
                            data-url="{{ route('admin.stages.destroy', $stage->id) }}"
                            data-id="{{ $stage->id }}"
                            data-name="{{ $stage->name }}" title="حذف">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-5">
                    <div class="empty-state">
                        <i class="fas fa-school mb-3 p-4 bg-light rounded-circle" style="font-size: 3rem; color: #d1d3e2;"></i>
                        <h5 class="text-gray-600">لا توجد مراحل مطابقة للبحث</h5>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($stages->hasPages())
<div class="card-footer bg-white border-0 py-3">
    {{ $stages->links() }}
</div>
@endif