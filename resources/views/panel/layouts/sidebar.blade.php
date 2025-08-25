<div class="vertical-menu">
    <div data-simplebar class="h-100">
        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                @php
                    $permissionDashboard = App\Models\RolePermission::getPermission('dashboard', Auth::user()->role_id);
                    $permissionUser = App\Models\RolePermission::getPermission('user', Auth::user()->role_id);
                    $permissionRole = App\Models\RolePermission::getPermission('role', Auth::user()->role_id);
                    $permissionPermission = App\Models\RolePermission::getPermission('permission', Auth::user()->role_id);
                    $permissionCategory = App\Models\RolePermission::getPermission('category', Auth::user()->role_id);
                    $permissionProduct = App\Models\RolePermission::getPermission('product', Auth::user()->role_id);
                    $permissionSetting = App\Models\RolePermission::getPermission('setting', Auth::user()->role_id);
                @endphp
                <li class="menu-title">Main</li>
                @if(!empty($permissionDashboard))
                <li>
                    <a href="{{ route('dashboard') }}" class="waves-effect">
                        <i class="mdi mdi-view-dashboard"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                @endif
                @if(!empty($permissionUser))
                <li>
                    <a href="{{ route('user_list') }}" class="waves-effect">
                        <i class="mdi mdi-calendar-check"></i>
                        <span>Users</span>
                    </a>
                </li> 
                @endif
                @if(!empty($permissionRole))
                <li>
                    <a href="{{ route('role_list') }}" class="waves-effect">
                        <i class="mdi mdi-calendar-check"></i>
                        <span>Roles</span>
                    </a>
                </li>
                @endif
                @if(!empty($permissionPermission))
                <li>
                    <a href="{{ route('permission_list') }}" class="waves-effect">
                        <i class="mdi mdi-calendar-check"></i>
                        <span>Permissions</span>
                    </a>
                </li>
                @endif
                @if(!empty($permissionCategory))
                <li>
                    <a href="calendar.html" class="waves-effect">
                        <i class="mdi mdi-calendar-check"></i>
                        <span>Category</span>
                    </a>
                </li> 
                @endif
                @if(!empty($permissionProduct))
                <li>
                    <a href="calendar.html" class="waves-effect">
                        <i class="mdi mdi-calendar-check"></i>
                        <span>Product</span>
                    </a>
                </li> 
                @endif
                @if(!empty($permissionSetting))
                <li>
                    <a href="calendar.html" class="waves-effect">
                        <i class="mdi mdi-calendar-check"></i>
                        <span>Setting</span>
                    </a>
                </li> 
                @endif
            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>