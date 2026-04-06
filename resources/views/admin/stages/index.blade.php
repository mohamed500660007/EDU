@extends('layouts.admin')

@section('title', 'المراحل الدراسية')
@section('page-title', 'المراحل الدراسية')
@section('breadcrumb')
<li class="breadcrumb-item">الهيكل الدراسي</li>
<li class="breadcrumb-item active">المراحل</li>
@endsection

@section('content')
<!-- Small Functional Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0 border-right-primary h-100 bg-white" style="border-right: 4px solid #4e73df !important;">
            <div class="card-body py-3 px-3 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-xs font-weight-bold text-primary text-uppercase mb-1 small">إجمالي المراحل</h6>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                </div>
                <div class="icon-circle bg-soft-primary"><i class="fas fa-school"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 border-right-success h-100 bg-white" style="border-right: 4px solid #1cc88a !important;">
            <div class="card-body py-3 px-3 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-xs font-weight-bold text-success text-uppercase mb-1 small">نشط مفعل</h6>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['active'] }}</div>
                </div>
                <div class="icon-circle bg-soft-success"><i class="fas fa-check-circle"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 border-right-danger h-100 bg-white" style="border-right: 4px solid #e74a3b !important;">
            <div class="card-body py-3 px-3 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-xs font-weight-bold text-danger text-uppercase mb-1 small">معطل مؤرشف</h6>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['inactive'] }}</div>
                </div>
                <div class="icon-circle bg-soft-danger"><i class="fas fa-ban"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100 d-flex align-items-center justify-content-center p-2" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
            <a href="{{ route('admin.stages.create') }}" class="text-white text-center w-100 py-2" style="text-decoration: none;">
                <i class="fas fa-plus-circle mb-1" style="font-size: 1.25rem;"></i>
                <div class="font-weight-bold small">إضافة مرحلة جديدة</div>
            </a>
        </div>
    </div>
</div>

<!-- Simple Fast Filters -->
<div class="card shadow-sm border-0 mb-4 bg-white">
    <div class="card-body py-3">
        <form id="filterForm" class="row align-items-center gx-2 mb-0">
            <div class="col-md-8">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-left-0"><i class="fa fa-search text-muted small"></i></span>
                    </div>
                    <input type="text" name="search" id="searchInput" class="form-control bg-light border-right-0" placeholder="بحث سريع بالمرحلة..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" id="statusSelect" class="form-control">
                    <option value="">كل الحالات</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشط</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>غير نشط</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="button" onclick="window.location.href='{{ route('admin.stages.index') }}'" class="btn btn-outline-secondary btn-block" title="إعادة تعيين">
                    <i class="fas fa-redo-alt fa-sm"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4 bg-white">
    <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white border-bottom">
        <h6 class="m-0 font-weight-bold text-primary">قائمة المراحل الدراسية</h6>
        <div id="loader" class="spinner-border spinner-border-sm text-primary" role="status" style="display: none;"></div>
    </div>
    <div class="card-body p-0" id="stagesTableContainer">
        @include('admin.stages._table')
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // AJAX Filtering Logic
        function fetchStages(url = "{{ route('admin.stages.index') }}") {
            const formData = $('#filterForm').serialize();
            const fullUrl = url.includes('?') ? (url + '&' + formData) : (url + '?' + formData);
            
            $('#loader').show();
            $('#stagesTableContainer').css('opacity', '0.5');

            $.ajax({
                url: url,
                data: formData,
                success: function(response) {
                    $('#stagesTableContainer').html(response);
                    $('#stagesTableContainer').css('opacity', '1');
                    $('#loader').hide();
                    window.history.pushState({}, '', fullUrl);
                },
                error: function() {
                    $('#loader').hide();
                    $('#stagesTableContainer').css('opacity', '1');
                }
            });
        }

        let delayTimer;
        $('#searchInput').on('keyup', function() {
            clearTimeout(delayTimer);
            delayTimer = setTimeout(function() {
                fetchStages();
            }, 600);
        });

        $('#statusSelect').on('change', function() {
            fetchStages();
        });

        $(document).on('click', '.pagination a', function(e) {
            e.preventDefault();
            fetchStages($(this).attr('href'));
        });

        // Delete Confirmation
        $(document).on('click', '.btn-delete', function() {
            const url = $(this).data('url');
            const name = $(this).data('name');
            
            Swal.fire({
                title: 'هل أنت متأكد؟',
                text: `أنت على وشك حذف المرحلة "${name}"!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'نعم، احذف',
                cancelButtonText: 'إلغاء'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = $('<form>', { method: 'POST', action: url });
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