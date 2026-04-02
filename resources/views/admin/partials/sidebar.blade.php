<!-- Sidebar Menu -->
<nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

        {{-- ===== لوحة التحكم ===== --}}
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               id="sidebar-dashboard">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>لوحة التحكم</p>
            </a>
        </li>

        {{-- ===== إدارة المستخدمين ===== --}}
        <li class="nav-header">إدارة المستخدمين</li>
        <li class="nav-item has-treeview {{ request()->routeIs('admin.users.*') || request()->routeIs('admin.teachers.*') || request()->routeIs('admin.students.*') ? 'menu-open' : '' }}">
            <a href="#"
               class="nav-link {{ request()->routeIs('admin.users.*') || request()->routeIs('admin.teachers.*') || request()->routeIs('admin.students.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-users"></i>
                <p>
                    المستخدمين
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}"
                       class="nav-link {{ request()->routeIs('admin.users.index') ? 'active' : '' }}"
                       id="sidebar-users-all">
                        <i class="fas fa-list-ul nav-icon"></i>
                        <p>كل المستخدمين</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.users.create') }}"
                       class="nav-link {{ request()->routeIs('admin.users.create') ? 'active' : '' }}"
                       id="sidebar-users-create">
                        <i class="fas fa-user-plus nav-icon"></i>
                        <p>إضافة مستخدم</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.teachers.index') }}"
                       class="nav-link {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}"
                       id="sidebar-teachers">
                        <i class="fas fa-chalkboard-teacher nav-icon"></i>
                        <p>المدرسين</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.students.index') }}"
                       class="nav-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}"
                       id="sidebar-students">
                        <i class="fas fa-user-graduate nav-icon"></i>
                        <p>الطلاب</p>
                    </a>
                </li>
            </ul>
        </li>

        {{-- ===== الهيكل الدراسي ===== --}}
        <li class="nav-header">الهيكل الدراسي</li>
        <li class="nav-item has-treeview {{ request()->routeIs('admin.stages.*') || request()->routeIs('admin.grades.*') || request()->routeIs('admin.subjects.*') ? 'menu-open' : '' }}">
            <a href="#"
               class="nav-link {{ request()->routeIs('admin.stages.*') || request()->routeIs('admin.grades.*') || request()->routeIs('admin.subjects.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-school"></i>
                <p>
                    البنية التعليمية
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="{{ route('admin.stages.index') }}"
                       class="nav-link {{ request()->routeIs('admin.stages.*') ? 'active' : '' }}"
                       id="sidebar-stages">
                        <i class="fas fa-layer-group nav-icon"></i>
                        <p>المراحل الدراسية</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.grades.index') }}"
                       class="nav-link {{ request()->routeIs('admin.grades.*') ? 'active' : '' }}"
                       id="sidebar-grades">
                        <i class="fas fa-bars nav-icon"></i>
                        <p>الصفوف الدراسية</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.subjects.index') }}"
                       class="nav-link {{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}"
                       id="sidebar-subjects">
                        <i class="fas fa-book nav-icon"></i>
                        <p>المواد الدراسية</p>
                    </a>
                </li>
            </ul>
        </li>

        {{-- ===== إدارة الكورسات ===== --}}
        <li class="nav-header">المحتوى التعليمي</li>
        <li class="nav-item has-treeview {{ request()->routeIs('admin.courses.*') || request()->routeIs('admin.units.*') || request()->routeIs('admin.lessons.*') ? 'menu-open' : '' }}">
            <a href="#"
               class="nav-link {{ request()->routeIs('admin.courses.*') || request()->routeIs('admin.units.*') || request()->routeIs('admin.lessons.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-book-open"></i>
                <p>
                    إدارة الكورسات
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="{{ route('admin.courses.index') }}"
                       class="nav-link {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}"
                       id="sidebar-courses">
                        <i class="fas fa-video nav-icon"></i>
                        <p>الكورسات</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.units.index') }}"
                       class="nav-link {{ request()->routeIs('admin.units.*') ? 'active' : '' }}"
                       id="sidebar-units">
                        <i class="fas fa-cubes nav-icon"></i>
                        <p>الوحدات</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.lessons.index') }}"
                       class="nav-link {{ request()->routeIs('admin.lessons.*') ? 'active' : '' }}"
                       id="sidebar-lessons">
                        <i class="fas fa-file-video nav-icon"></i>
                        <p>الدروس</p>
                    </a>
                </li>
            </ul>
        </li>

        {{-- ===== نظام الامتحانات ===== --}}
        <li class="nav-header">نظام الامتحانات</li>
        <li class="nav-item has-treeview {{ request()->routeIs('admin.exams.*') || request()->routeIs('admin.questions.*') || request()->routeIs('admin.exam-attempts.*') ? 'menu-open' : '' }}">
            <a href="#"
               class="nav-link {{ request()->routeIs('admin.exams.*') || request()->routeIs('admin.questions.*') || request()->routeIs('admin.exam-attempts.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-clipboard-list"></i>
                <p>
                    الامتحانات
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="{{ route('admin.exams.index') }}"
                       class="nav-link {{ request()->routeIs('admin.exams.*') ? 'active' : '' }}"
                       id="sidebar-exams">
                        <i class="fas fa-clipboard-check nav-icon"></i>
                        <p>الامتحانات</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.questions.index') }}"
                       class="nav-link {{ request()->routeIs('admin.questions.*') ? 'active' : '' }}"
                       id="sidebar-questions">
                        <i class="fas fa-database nav-icon"></i>
                        <p>بنك الأسئلة</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.exam-attempts.index') }}"
                       class="nav-link {{ request()->routeIs('admin.exam-attempts.*') ? 'active' : '' }}"
                       id="sidebar-exam-attempts">
                        <i class="fas fa-user-edit nav-icon"></i>
                        <p>محاولات الامتحانات</p>
                    </a>
                </li>
            </ul>
        </li>

        {{-- ===== المدفوعات والاشتراكات ===== --}}
        <li class="nav-header">المالية</li>
        <li class="nav-item has-treeview {{ request()->routeIs('admin.subscriptions.*') || request()->routeIs('admin.payments.*') || request()->routeIs('admin.coupons.*') ? 'menu-open' : '' }}">
            <a href="#"
               class="nav-link {{ request()->routeIs('admin.subscriptions.*') || request()->routeIs('admin.payments.*') || request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-credit-card"></i>
                <p>
                    المدفوعات والاشتراكات
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="{{ route('admin.subscriptions.index') }}"
                       class="nav-link {{ request()->routeIs('admin.subscriptions.*') ? 'active' : '' }}"
                       id="sidebar-subscriptions">
                        <i class="fas fa-id-card nav-icon"></i>
                        <p>الاشتراكات</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.payments.index') }}"
                       class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}"
                       id="sidebar-payments">
                        <i class="fas fa-wallet nav-icon"></i>
                        <p>المدفوعات</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.coupons.index') }}"
                       class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}"
                       id="sidebar-coupons">
                        <i class="fas fa-tags nav-icon"></i>
                        <p>كوبونات الخصم</p>
                    </a>
                </li>
            </ul>
        </li>

        {{-- ===== الذكاء الاصطناعي ===== --}}
        <li class="nav-header">الذكاء الاصطناعي</li>
        <li class="nav-item has-treeview {{ request()->routeIs('admin.ai-conversations.*') || request()->routeIs('admin.ai-messages.*') ? 'menu-open' : '' }}">
            <a href="#"
               class="nav-link {{ request()->routeIs('admin.ai-conversations.*') || request()->routeIs('admin.ai-messages.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-robot"></i>
                <p>
                    نظام AI
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="{{ route('admin.ai-conversations.index') }}"
                       class="nav-link {{ request()->routeIs('admin.ai-conversations.*') ? 'active' : '' }}"
                       id="sidebar-ai-conversations">
                        <i class="fas fa-comments nav-icon"></i>
                        <p>المحادثات</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.ai-messages.index') }}"
                       class="nav-link {{ request()->routeIs('admin.ai-messages.*') ? 'active' : '' }}"
                       id="sidebar-ai-messages">
                        <i class="fas fa-envelope-open-text nav-icon"></i>
                        <p>الرسائل</p>
                    </a>
                </li>
            </ul>
        </li>

        {{-- ===== التقارير ===== --}}
        <li class="nav-header">التقارير والتحليلات</li>
        <li class="nav-item has-treeview {{ request()->routeIs('admin.reports.*') ? 'menu-open' : '' }}">
            <a href="#"
               class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-chart-bar"></i>
                <p>
                    التقارير
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="{{ route('admin.reports.students') }}"
                       class="nav-link {{ request()->routeIs('admin.reports.students') ? 'active' : '' }}"
                       id="sidebar-reports-students">
                        <i class="fas fa-chart-pie nav-icon"></i>
                        <p>تقارير الطلاب</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.reports.courses') }}"
                       class="nav-link {{ request()->routeIs('admin.reports.courses') ? 'active' : '' }}"
                       id="sidebar-reports-courses">
                        <i class="fas fa-chart-line nav-icon"></i>
                        <p>تقارير الكورسات</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.reports.payments') }}"
                       class="nav-link {{ request()->routeIs('admin.reports.payments') ? 'active' : '' }}"
                       id="sidebar-reports-payments">
                        <i class="fas fa-chart-area nav-icon"></i>
                        <p>تقارير المدفوعات</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.reports.exams') }}"
                       class="nav-link {{ request()->routeIs('admin.reports.exams') ? 'active' : '' }}"
                       id="sidebar-reports-exams">
                        <i class="fas fa-poll nav-icon"></i>
                        <p>تقارير الامتحانات</p>
                    </a>
                </li>
            </ul>
        </li>

        {{-- ===== الإعدادات ===== --}}
        <li class="nav-header">الإعدادات</li>
        <li class="nav-item has-treeview {{ request()->routeIs('admin.settings.*') || request()->routeIs('admin.notifications.*') ? 'menu-open' : '' }}">
            <a href="#"
               class="nav-link {{ request()->routeIs('admin.settings.*') || request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-cogs"></i>
                <p>
                    الإعدادات
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="{{ route('admin.settings.general') }}"
                       class="nav-link {{ request()->routeIs('admin.settings.general') ? 'active' : '' }}"
                       id="sidebar-settings-general">
                        <i class="fas fa-sliders-h nav-icon"></i>
                        <p>الإعدادات العامة</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.settings.notifications') }}"
                       class="nav-link {{ request()->routeIs('admin.settings.notifications') ? 'active' : '' }}"
                       id="sidebar-settings-notifications">
                        <i class="fas fa-bell-slash nav-icon"></i>
                        <p>إعدادات الإشعارات</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.notifications.index') }}"
                       class="nav-link {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}"
                       id="sidebar-notifications">
                        <i class="fas fa-paper-plane nav-icon"></i>
                        <p>إدارة الإشعارات</p>
                    </a>
                </li>
            </ul>
        </li>

    </ul>
</nav>
