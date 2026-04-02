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
                <tr>
                    <td>1</td>
                    <td><strong>المرحلة الابتدائية</strong></td>
                    <td><code>primary</code></td>
                    <td>المرحلة الابتدائية من الصف الأول إلى السادس</td>
                    <td><span class="badge badge-info">6</span></td>
                    <td>1</td>
                    <td><span class="badge badge-success">نشط</span></td>
                    <td class="table-actions">
                        <a href="{{ route('admin.stages.edit', 1) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td><strong>المرحلة الإعدادية</strong></td>
                    <td><code>middle</code></td>
                    <td>المرحلة الإعدادية من الصف الأول إلى الثالث</td>
                    <td><span class="badge badge-info">3</span></td>
                    <td>2</td>
                    <td><span class="badge badge-success">نشط</span></td>
                    <td class="table-actions">
                        <a href="{{ route('admin.stages.edit', 2) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td><strong>المرحلة الثانوية</strong></td>
                    <td><code>secondary</code></td>
                    <td>المرحلة الثانوية من الصف الأول إلى الثالث</td>
                    <td><span class="badge badge-info">3</span></td>
                    <td>3</td>
                    <td><span class="badge badge-success">نشط</span></td>
                    <td class="table-actions">
                        <a href="{{ route('admin.stages.edit', 3) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
