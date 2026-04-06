@extends('layouts.admin')
@section('title', 'إدارة الدروس')
@section('page-title', 'إدارة الدروس')

@section('breadcrumb')
    <li class="breadcrumb-item">المحتوى التعليمي</li>
    <li class="breadcrumb-item active">الدروس</li>
@endsection

@section('content')
<!-- Small Functional Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0 border-right-primary h-100 bg-white" style="border-right: 4px solid #4e73df !important;">
            <div class="card-body py-3 px-3 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-xs font-weight-bold text-primary text-uppercase mb-1 small">إجمالي الدروس</h6>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                </div>
                <div class="icon-circle bg-soft-primary"><i class="fas fa-play-circle"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 border-right-success h-100 bg-white" style="border-right: 4px solid #1cc88a !important;">
            <div class="card-body py-3 px-3 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-xs font-weight-bold text-success text-uppercase mb-1 small">دروس نشطة</h6>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['active'] }}</div>
                </div>
                <div class="icon-circle bg-soft-success"><i class="fas fa-check-circle"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 border-right-secondary h-100 bg-white" style="border-right: 4px solid #858796 !important;">
            <div class="card-body py-3 px-3 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-xs font-weight-bold text-secondary text-uppercase mb-1 small">دروس مؤرشفة</h6>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['inactive'] }}</div>
                </div>
                <div class="icon-circle bg-soft-secondary"><i class="fas fa-eye-slash"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100 d-flex align-items-center justify-content-center p-2" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
            <a href="{{ route('admin.lessons.create') }}" class="text-white text-center w-100 py-2" style="text-decoration: none;">
                <i class="fas fa-plus-circle mb-1" style="font-size: 1.25rem;"></i>
                <div class="font-weight-bold small">إضافة درس جديد</div>
            </a>
        </div>
    </div>
</div>

<!-- Simple Fast Filters -->
<div class="card shadow-sm border-0 mb-4 bg-white">
    <div class="card-body py-3">
        <form id="filterForm" class="row align-items-center gx-2 mb-0">
            <div class="col-md-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-left-0"><i class="fa fa-search text-muted small"></i></span>
                    </div>
                    <input type="text" name="search" id="searchInput" class="form-control bg-light border-right-0" placeholder="بحث سريع بالمحتوى..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="unit_id" id="unitSelect" class="form-control">
                    <option value="">كل الوحدات الدراسية</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}" {{ request('unit_id') == $unit->id ? 'selected' : '' }}>{{ $unit->name }} ({{ $unit->course->name }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" id="statusSelect" class="form-control">
                    <option value="">كل الحالات</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشط</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>غير نشط</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="button" onclick="window.location.href='{{ route('admin.lessons.index') }}'" class="btn btn-outline-secondary btn-block" title="إعادة تعيين">
                    <i class="fas fa-redo-alt fa-sm"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4 bg-white">
    <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white border-bottom">
        <h6 class="m-0 font-weight-bold text-primary">قائمة الدروس التعليمية</h6>
        <div id="loader" class="spinner-border spinner-border-sm text-primary" role="status" style="display: none;"></div>
    </div>
    <div class="card-body p-0" id="lessonsTableContainer">
        @include('admin.lessons._table')
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // AJAX Filtering Logic
        function fetchLessons(url = "{{ route('admin.lessons.index') }}") {
            const formData = $('#filterForm').serialize();
            
            $('#loader').show();
            $('#lessonsTableContainer').css('opacity', '0.5');

            $.ajax({
                url: url,
                data: formData,
                success: function(response) {
                    $('#lessonsTableContainer').html(response);
                    $('#lessonsTableContainer').css('opacity', '1');
                    $('#loader').hide();
                },
                error: function() {
                    $('#loader').hide();
                    $('#lessonsTableContainer').css('opacity', '1');
                    Swal.fire('خطأ', 'فشل في تحديث البيانات', 'error');
                }
            });
        }

        // Debounce for search input
        let delayTimer;
        $('#searchInput').on('keyup', function() {
            clearTimeout(delayTimer);
            delayTimer = setTimeout(function() {
                fetchLessons();
            }, 500);
        });

        // Instant trigger for selects
        $('#unitSelect, #statusSelect').on('change', function() {
            fetchLessons();
        });

        // Handle pagination via AJAX
        $(document).on('click', '.pagination a', function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            fetchLessons(url);
        });

        // Delete Confirmation
        $(document).on('click', '.btn-delete', function() {
            const url = $(this).data('url');
            const title = $(this).data('title');
            
            Swal.fire({
                title: 'هل أنت متأكد من الحذف؟',
                text: `أنت على وشك حذف الدرس "${title}". لا يمكن التراجع عن هذا الإجراء!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'نعم، احذف',
                cancelButtonText: 'إلغاء'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = $('<form>', {
                        method: 'POST',
                        action: url
                    });
                    form.append($('<input>', { name: '_token', value: '{{ csrf_token() }}' }));
                    form.append($('<input>', { name: '_method', value: 'DELETE' }));
                    $('body').append(form);
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
