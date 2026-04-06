<div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead class="bg-light">
            <tr>
                <th class="text-center" style="width: 60px;">#</th>
                <th>عنوان الدرس</th>
                <th>الوحدة / الدورة</th>
                <th class="text-center">الترتيب</th>
                <th class="text-center">الحالة</th>
                <th class="text-center">الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @php $lastUnit = null; @endphp
            @forelse($lessons as $lesson)
                @if($lastUnit != $lesson->unit_id)
                    <tr class="bg-light-soft">
                        <td colspan="6" class="font-weight-bold px-4 py-2 border-top">
                            <i class="fas fa-layer-group text-primary mr-1"></i> وحدة: {{ $lesson->unit->name }} 
                            <span class="text-muted font-weight-normal small">({{ $lesson->unit->course->name }})</span>
                        </td>
                    </tr>
                    @php $lastUnit = $lesson->unit_id; @endphp
                @endif
                <tr>
                    <td class="text-center text-muted font-weight-bold">
                        {{ ($lessons->currentPage() - 1) * $lessons->perPage() + $loop->iteration }}
                    </td>
                    <td>
                        <div class="font-weight-bold text-dark">{{ $lesson->title }}</div>
                        @if($lesson->is_free)
                            <span class="badge badge-success small">مجاني</span>
                        @endif
                    </td>
                    <td>{{ $lesson->unit->name }}</td>
                    <td class="text-center font-weight-bold">
                        <span class="badge badge-light border">{{ $lesson->order_index }}</span>
                    </td>
                    <td class="text-center">
                        <form action="{{ route('admin.lessons.toggle-status', $lesson->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" 
                                       id="statusSwitch{{ $lesson->id }}" 
                                       {{ $lesson->is_active ? 'checked' : '' }}
                                       onchange="this.form.submit()">
                                <label class="custom-control-label cursor-pointer" for="statusSwitch{{ $lesson->id }}"></label>
                            </div>
                        </form>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center align-items-center">
                            <a href="{{ route('admin.lessons.edit', $lesson->id) }}" 
                               class="btn-action bg-soft-primary mr-2" title="تعديل">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn-action bg-soft-danger btn-delete" 
                                    data-url="{{ route('admin.lessons.destroy', $lesson->id) }}" 
                                    data-title="{{ $lesson->title }}" title="حذف">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-book-open mb-3" style="font-size: 3rem; color: #d1d3e2;"></i>
                            <h5 class="text-gray-600">لا توجد دروس مضافة حالياً</h5>
                            <a href="{{ route('admin.lessons.create') }}" class="btn btn-primary mt-2">إضافة درس</a>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($lessons->hasPages())
    <div class="card-footer bg-white py-3 border-0">
        {{ $lessons->links() }}
    </div>
@endif
