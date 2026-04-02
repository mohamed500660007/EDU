@extends('layouts.admin')

@section('title', 'تعديل المستخدم')
@section('page-title', 'تعديل المستخدم')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">المستخدمين</a></li>
    <li class="breadcrumb-item active">تعديل</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user-edit"></i> تعديل بيانات المستخدم</h3>
            </div>
            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">الاسم الكامل <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" value="أحمد محمد علي" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">البريد الإلكتروني <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" value="ahmed@example.com" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password">كلمة المرور الجديدة</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="اتركه فارغاً إذا لم ترد التغيير">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="role">الدور <span class="text-danger">*</span></label>
                                <select class="form-control custom-select" id="role" name="role" required>
                                    <option value="teacher" selected>مدرس</option>
                                    <option value="student">طالب</option>
                                    <option value="admin">مدير</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone">رقم الهاتف</label>
                                <input type="text" class="form-control" id="phone" name="phone" value="01012345678">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="avatar">الصورة الشخصية</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="avatar" name="avatar" accept="image/*">
                                    <label class="custom-file-label" for="avatar">اختر صورة جديدة...</label>
                                </div>
                            </div>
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
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> حفظ التغييرات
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
                <h3 class="card-title"><i class="fas fa-user"></i> معلومات المستخدم</h3>
            </div>
            <div class="card-body text-center">
                <img src="https://ui-avatars.com/api/?name=أحمد+محمد&background=4e73df&color=fff&size=128" class="img-circle elevation-2" style="width: 100px; height: 100px;" alt="صورة المستخدم">
                <h4 class="mt-3">أحمد محمد علي</h4>
                <p class="text-muted">ahmed@example.com</p>
                <span class="badge badge-primary">مدرس</span>
                <hr>
                <div class="text-right">
                    <p><strong>تاريخ التسجيل:</strong> 2026-03-15</p>
                    <p><strong>آخر تحديث:</strong> 2026-04-01</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
