<!-- Admin Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Right navbar links (appears on right in RTL) -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('admin.dashboard') }}" class="nav-link">
                <i class="fas fa-home"></i> الرئيسية
            </a>
        </li>
    </ul>

    <!-- Left navbar links (appears on left in RTL) -->
    <ul class="navbar-nav" style="margin-right: auto;">
        <!-- Messages Dropdown -->
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#" id="navbar-messages-dropdown">
                <i class="far fa-comments"></i>
                <span class="badge badge-danger navbar-badge">3</span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg" style="left: 0; right: auto;">
                <span class="dropdown-item dropdown-header">3 رسائل جديدة</span>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                    <div class="media">
                        <img src="https://ui-avatars.com/api/?name=أحمد&background=4e73df&color=fff&size=50"
                             alt="أحمد" class="img-size-50 img-circle" style="margin-left: 10px;">
                        <div class="media-body">
                            <h3 class="dropdown-item-title">
                                أحمد محمد
                                <span style="float: left;"><i class="fas fa-star text-warning"></i></span>
                            </h3>
                            <p class="text-sm">سؤال في الدرس الجديد...</p>
                            <p class="text-sm text-muted"><i class="far fa-clock"></i> منذ 4 ساعات</p>
                        </div>
                    </div>
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                    <div class="media">
                        <img src="https://ui-avatars.com/api/?name=مريم&background=1cc88a&color=fff&size=50"
                             alt="مريم" class="img-size-50 img-circle" style="margin-left: 10px;">
                        <div class="media-body">
                            <h3 class="dropdown-item-title">مريم أحمد</h3>
                            <p class="text-sm">شكراً على الشرح الممتاز!</p>
                            <p class="text-sm text-muted"><i class="far fa-clock"></i> منذ 8 ساعات</p>
                        </div>
                    </div>
                </a>
                <div class="dropdown-divider"></div>
                <a href="{{ route('admin.notifications.index') }}" class="dropdown-item dropdown-footer">
                    عرض كل الرسائل
                </a>
            </div>
        </li>

        <!-- Notifications Dropdown -->
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#" id="navbar-notifications-dropdown">
                <i class="far fa-bell"></i>
                <span class="badge badge-warning navbar-badge">6</span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg" style="left: 0; right: auto;">
                <span class="dropdown-item dropdown-header">6 إشعارات</span>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-user-plus text-success"></i> 3 طلاب مسجلين جدد
                    <span style="float: left;" class="text-muted text-sm">منذ 5 دقائق</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-credit-card text-info"></i> عملية دفع جديدة
                    <span style="float: left;" class="text-muted text-sm">منذ ساعة</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-file-alt text-warning"></i> امتحان جديد بانتظار المراجعة
                    <span style="float: left;" class="text-muted text-sm">منذ 3 ساعات</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="{{ route('admin.notifications.index') }}" class="dropdown-item dropdown-footer">
                    عرض كل الإشعارات
                </a>
            </div>
        </li>

        <!-- Fullscreen -->
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button" id="navbar-fullscreen">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>

        <!-- User Account Dropdown -->
        <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" id="navbar-user-dropdown">
                <img src="https://ui-avatars.com/api/?name=مدير+النظام&background=4e73df&color=fff&size=160&font-size=0.4"
                     class="user-image img-circle elevation-2" alt="مدير النظام">
                <span class="d-none d-md-inline">مدير النظام</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-lg" style="left: 0; right: auto;">
                <li class="user-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
                    <img src="https://ui-avatars.com/api/?name=مدير+النظام&background=4e73df&color=fff&size=160&font-size=0.4"
                         class="img-circle elevation-2" alt="مدير النظام">
                    <p>
                        مدير النظام
                        <small>مدير المنصة التعليمية</small>
                    </p>
                </li>
                <li class="user-body">
                    <div class="row">
                        <div class="col-4 text-center">
                            <a href="#">الملف الشخصي</a>
                        </div>
                        <div class="col-4 text-center">
                            <a href="{{ route('admin.settings.general') }}">الإعدادات</a>
                        </div>
                        <div class="col-4 text-center">
                            <a href="#">المساعدة</a>
                        </div>
                    </div>
                </li>
                <li class="user-footer">
                    <a href="#" class="btn btn-default btn-flat">الملف الشخصي</a>
                    <a href="#" class="btn btn-default btn-flat" style="float: left;">تسجيل الخروج</a>
                </li>
            </ul>
        </li>
    </ul>
</nav>
