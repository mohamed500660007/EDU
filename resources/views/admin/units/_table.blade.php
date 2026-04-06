<div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead class="bg-light">
            <tr>
                <th class="text-center" style="width: 60px;">#</th>
                <th>اسم الوحدة</th>
                <th>الدورة التابعة لها</th>
                <th class="text-center">الترتيب</th>
                <th class="text-center">الحالة</th>
                <th class="text-center">الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @php $lastCourse = null; @endphp
            @forelse($units as $unit)
                @if($lastCourse != $unit->course_id)
                    <tr class="bg-light-soft">
                        <td colspan="6" class="font-weight-bold px-4 py-2 border-top">
                            <i class="fas fa-graduation-cap text-primary mr-1"></i> دورة: {{ $unit->course->name }}
                        </td>
                    </tr>
                    @php $lastCourse = $unit->course_id; @endphp
                @endif
                <tr>
                    <td class="text-center text-muted font-weight-bold">
                        {{ ($units->currentPage() - 1) * $units->perPage() + $loop->iteration }}
                    </td>
                    <td class="font-weight-bold text-dark">{{ $unit->name }}</td>
                    <td>{{ $unit->course->name ?? 'N/A' }}</td>
                    <td class="text-center font-weight-bold">
                        <span class="badge badge-light border">{{ $unit->order_index }}</span>
                    </td>
                    <td class="text-center">
                        <form action="{{ route('admin.units.toggle-status', $unit->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" 
                                       id="statusSwitch{{ $unit->id }}" 
                                       {{ $unit->is_active ? 'checked' : '' }}
                                       onchange="this.form.submit()">
                                <label class="custom-control-label cursor-pointer" for="statusSwitch{{ $unit->id }}"></label>
                            </div>
                        </form>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center align-items-center">
                            <a href="{{ route('admin.units.edit', $unit->id) }}" 
                               class="btn-action bg-soft-primary mr-2" title="تعديل">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn-action bg-soft-danger btn-delete" 
                                    data-url="{{ route('admin.units.destroy', $unit->id) }}" 
                                    data-name="{{ $unit->name }}" title="حذف">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-layer-group mb-3" style="font-size: 3rem; color: #d1d3e2;"></i>
                            <h5 class="text-gray-600">لا توجد وحدات مضافة حالياً</h5>
                            <a href="{{ route('admin.units.create') }}" class="btn btn-primary mt-2">إضافة وحدة</a>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($units->hasPages())
    <div class="card-footer bg-white py-3 border-0">
        {{ $units->links() }}
    </div>
@endif
