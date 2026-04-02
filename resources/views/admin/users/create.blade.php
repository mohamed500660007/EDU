@extends('layouts.admin')

@section('title', 'إضافة مستخدم جديد')
@section('page-title', 'إضافة مستخدم جديد')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">المستخدمين</a></li>
    <li class="breadcrumb-item active">إضافة جديد</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user-plus"></i> بيانات المستخدم</h3>
            </div>
            <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">الاسم الكامل <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="أدخل الاسم الكامل" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">البريد الإلكتروني <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="أدخل البريد الإلكتروني" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password">كلمة المرور <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="أدخل كلمة المرور" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password_confirmation">تأكيد كلمة المرور <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="أعد إدخال كلمة المرور" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="role">الدور <span class="text-danger">*</span></label>
                                <select class="form-control custom-select" id="role" name="role" required>
                                    <option value="">اختر الدور...</option>
                                    <option value="teacher">مدرس</option>
                                    <option value="student">طالب</option>
                                    <option value="admin">مدير</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone">رقم الهاتف</label>
                                <input type="text" class="form-control" id="phone" name="phone" placeholder="أدخل رقم الهاتف">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="avatar">الصورة الشخصية</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="avatar" name="avatar" accept="image/*">
                            <label class="custom-file-label" for="avatar">اختر صورة...</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" checked>
                            <label class="custom-control-label" for="is_active">الحساب نشط</label>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary" id="btn-save-user">
                        <i class="fas fa-save"></i> حفظ المستخدم
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> إلغاء
                    </a>
                </div>
            </form>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-info-circle"></i> ملاحظات</h3>
            </div>
            <div class="card-body">
                <div class="callout callout-info">
                    <h5>معلومات مهمة</h5>
                    <p>الحقول المميزة بـ <span class="text-danger">*</span> مطلوبة.</p>
                </div>
                <div class="callout callout-warning">
                    <h5>كلمة المرور</h5>
                    <p>يجب أن تكون كلمة المرور 8 أحرف على الأقل.</p>
                </div>
                <div class="callout callout-success">
                    <h5>الأدوار</h5>
                    <ul class="list-unstyled">
                        <li><span class="badge badge-primary">مدرس</span> - إدارة المحتوى والامتحانات</li>
                        <li class="mt-1"><span class="badge badge-success">طالب</span> - عرض الدروس وحل الامتحانات</li>
                        <li class="mt-1"><span class="badge badge-danger">مدير</span> - صلاحيات كاملة</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
