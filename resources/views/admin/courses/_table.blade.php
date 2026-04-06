<div class="table-responsive">
    <table class="table table-premium mb-0">
        <thead>
            <tr>
                <th class="text-center" style="width: 60px;">#</th>
                <th>الدورة</th>
                <th>المادة / الصف</th>
                <th class="text-center">السعر</th>
                <th class="text-center">الحالة</th>
                <th class="text-center">الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courses as $course)
                <tr>
                    <td class="text-center text-muted font-weight-bold">
                        {{ ($courses->currentPage() - 1) * $courses->perPage() + $loop->iteration }}
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="subject-icon-box bg-soft-primary overflow-hidden">
                                @if($course->thumbnail)
                                    <img src="{{ asset('storage/'.$course->thumbnail) }}" alt="" class="img-fluid">
                                @else
                                    <i class="fas fa-image text-muted"></i>
                                @endif
                            </div>
                            <div>
                                <div class="font-weight-bold text-dark" style="font-size: 15px;">{{ $course->name }}</div>
                                <div class="text-muted small"><span class="badge badge-light border">{{ strtoupper($course->type) }}</span></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="font-weight-bold text-info">{{ $course->subject->name ?? 'N/A' }}</div>
                        <div class="text-muted small">{{ $course->subject->grade->name ?? '' }}</div>
                    </td>
                    <td class="text-center">
                        <span class="font-weight-bold text-success">{{ number_format($course->price, 2) }} ج.م</span>
                    </td>
                    <td class="text-center">
                        <form action="{{ route('admin.courses.toggle-status', $course->id) }}" method="POST" class="toggle-status-form">
                            @csrf
                            @method('PATCH')
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" 
                                       id="statusSwitch{{ $course->id }}" 
                                       {{ $course->is_active ? 'checked' : '' }}
                                       onchange="this.form.submit()">
                                <label class="custom-control-label cursor-pointer" for="statusSwitch{{ $course->id }}"></label>
                            </div>
                        </form>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center align-items-center">
                            <a href="{{ route('admin.courses.edit', $course->id) }}" 
                               class="btn-action bg-soft-info mr-2" title="تعديل">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn-action bg-soft-danger btn-delete" 
                                    data-url="{{ route('admin.courses.destroy', $course->id) }}" 
                                    data-name="{{ $course->name }}" title="حذف">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-search mb-3 text-muted" style="font-size: 3rem;"></i>
                            <h5 class="text-gray-600">لا توجد دورات مطابقة للبحث حاليا</h5>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($courses->hasPages())
    <div class="card-footer bg-white py-3 border-0">
        {{ $courses->links() }}
    </div>
@endif
