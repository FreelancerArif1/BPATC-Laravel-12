<div id="layoutSidenav_nav">

    {{-- <div class="user_profile">
        <img class="profile-image"
            src="{{ Auth::user()->profile_image ? asset(Auth::user()->profile_image) : asset('assets/img/no-img.jpg') }}"
            alt="">

        <div class="profile-title text-capitalize">{{ Auth::user()->name }}</div>
        <div class="profile-description">{{ Auth::user()->roles->name }}</div>
    </div> --}}

    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">

            <div class="nav">

                {{-- admin  --}}
                @if (Helper::hasRight('dashboard.view'))
                    <a title="Dashboard" class="nav-link {{ Route::is('admin.index') ? 'active' : '' }}"
                        href="{{ route('admin.index') }}" href="{{ route('admin.index') }}">
                        <div class="sb-nav-link-icon icon_class"><i class="ph-bold ph-house"></i></div>
                        <div class="title_class">Dashboard</div>
                    </a>
                @endif
                @if (Helper::hasRight('assets management.view'))
                    <a title="Assets Management" class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                        data-bs-target="#callForNotice"
                        aria-expanded="@if (Route::is('admin.items.categories.index')) true @else false @endif"
                        aria-controls="collapseLayouts">
                        <div class="sb-nav-link-icon icon_class">
                            <i class="ph-bold ph-folder-simple-star"></i>
                        </div>
                        <div class="title_class"> Assets Management </div>
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>

                    </a>
                    <div class="collapse @if (Route::is('admin.items.categories.index*') ||
                            Route::is('admin.items.index') ||
                            Route::is('admin.items.details.index') ||
                            Route::is('admin.items.stock.index*')) show @endif" id="callForNotice"
                        aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav down">
                            @if (Helper::hasRight('Item-categories.view'))
                                <a title="Item Categories"
                                    class="nav-link {{ Route::is('admin.items.categories.index') ? 'active' : '' }}"
                                    href="{{ route('admin.items.categories.index') }}">
                                    <div class="sb-nav-link-icon icon_class">
                                        <i class="ph-bold ph-list-plus"></i>
                                    </div>
                                    <div class="title_class"> Item Categories </div>
                                </a>
                            @endif

                            @if (Helper::hasRight('Item.view'))
                                <a title="Items" class="nav-link {{ Route::is('admin.items.index') ? 'active' : '' }}"
                                    href="{{ route('admin.items.index') }}">
                                    <div class="sb-nav-link-icon icon_class">
                                        <i class="ph-bold ph-list-bullets"></i>
                                    </div>
                                    <div class="title_class"> Items </div>
                                </a>
                            @endif

                            @if (Helper::hasRight('Item.view'))
                                <a title="Items"
                                    class="nav-link {{ Route::is('admin.items.details.index') ? 'active' : '' }}"
                                    href="{{ route('admin.items.details.index') }}">
                                    <div class="sb-nav-link-icon icon_class">
                                        <i class="ph ph-list-numbers"></i>
                                    </div>
                                    <div class="title_class"> Items Details </div>
                                </a>
                            @endif

                            @if (Helper::hasRight('Item-stocks.view'))
                                <a title="Items Stocks"
                                    class="nav-link {{ Route::is('admin.items.stock.index*') ? 'active' : '' }}"
                                    href="{{ route('admin.items.stock.index') }}">
                                    <div class="sb-nav-link-icon icon_class">
                                        <i class="ph-bold ph-chart-bar"></i>
                                    </div>
                                    <div class="title_class">Assets</div>
                                </a>
                            @endif

                        </nav>
                    </div>
                @endif


                @if (Helper::hasRight('requisition.view'))
                    <a title="Requisition" class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                        data-bs-target="#ReqNav"
                        aria-expanded="@if (Route::is('admin.requisition.stock.index') || request()->route('type') === 'requisition') true @else false @endif"
                        aria-controls="collapseLayouts">
                        <div class="sb-nav-link-icon icon_class">
                            <i class="ph-bold ph-lamp-pendant"></i>
                        </div>

                        <div class="title_class">Requisition</div>
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse @if (Route::is('admin.requisition.stock.index') ||
                            Route::is('admin.maintenance.stock.index') ||
                            request()->route('type') === 'requisition') show @endif" id="ReqNav"
                        aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav down">
                            @if (Helper::hasRight('requisition.view'))
                                <a title="Requisition"
                                    class="nav-link {{ Route::is('admin.requisition.stock.index') || request()->route('type') === 'requisition' ? 'active' : '' }}"
                                    href="{{ route('admin.requisition.stock.index') }}">

                                    <div class="sb-nav-link-icon icon_class">
                                        <i class="ph-bold ph-bell"></i>
                                    </div>
                                    <div class="title_class">Requisition </div>

                                </a>
                            @endif
                            {{-- @if (Helper::hasRight('maintenance.view'))
                                <a title="Replacement"
                                    class="nav-link {{ Route::is('admin.maintenance.stock.index') ? 'active' : '' }}"
                                    href="{{ route('admin.maintenance.stock.index') }}">
                                    <div class="sb-nav-link-icon icon_class">
                                        <i class="ph-bold ph-swap"></i>
                                    </div>
                                    <div class="title_class">Replacement</div>

                                </a>
                            @endif --}}

                        </nav>
                    </div>
                @endif


                @php
                    use Illuminate\Support\Str;

                    $issueRoutes = [
                        'admin.issue.index',
                        'admin.issue.product',
                        'admin.issue.rental',
                        'admin.issue.replace',
                        'admin.issue.return',
                        'admin.issue.printing-job',
                        'admin.issue.hiring-requisition',
                    ];

                    $isIssueActive =
                        Route::is($issueRoutes) || Str::startsWith((string) request()->route('type'), 'issue-');
                @endphp

                @php
                    $segment2 = request()->segment(2);
                    $segment3 = request()->segment(3);
                @endphp
                {{-- Issue Requisition --}}
                @if (Helper::hasRight('issue.view'))
                    <a title="Issue Requisition" class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                        data-bs-target="#issueNav"
                        aria-expanded="@if (Route::is('admin.issue.index')) true @else false @endif"
                        aria-controls="collapseLayouts">
                        <div class="sb-nav-link-icon icon_class">
                            <i class="ph ph-clipboard-text"></i>
                        </div>

                        <div class="title_class">Issue Requisition</div>
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>



                    <div class="collapse {{ $isIssueActive ? 'show' : '' }}" id="issueNav"
                        aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav down">
                            @if (Helper::hasRight('issue.view'))
                                <a title="Issue Requisition"
                                    class="nav-link {{ Route::is('admin.issue.index') || ($segment2 === 'issue' && $segment3 === 'product') || request()->route('type') === 'issue-Product' ? 'active' : '' }}"
                                    href="{{ route('admin.issue.index') }}">

                                    <div class="sb-nav-link-icon icon_class">
                                        <i class="ph ph-package"></i>
                                    </div>
                                    <div class="title_class">Product Requisition </div>

                                </a>
                            @endif
                            @if (Helper::hasRight('issue.view'))
                                <a title="Rental"
                                    class="nav-link {{ Route::is('admin.issue.rental') || request()->route('type') === 'issue-Rental' ? 'active' : '' }}"
                                    href="{{ route('admin.issue.rental') }}">
                                    <div class="sb-nav-link-icon icon_class">
                                        <i class="ph ph-calendar-check"></i>
                                    </div>
                                    <div class="title_class">Rental Requisition</div>

                                </a>
                            @endif
                            @if (Helper::hasRight('issue.view'))
                                <a title="Printing Job"
                                    class="nav-link {{ Route::is('admin.issue.printing-job') || request()->route('type') === 'issue-Printing Job' ? 'active' : '' }}"
                                    href="{{ route('admin.issue.printing-job') }}">
                                    <div class="sb-nav-link-icon icon_class">
                                        <i class="ph ph-printer"></i>
                                    </div>
                                    <div class="title_class">Printing Requisition</div>

                                </a>
                            @endif
                            @if (Helper::hasRight('issue.view'))
                                <a title="Return"
                                    class="nav-link {{ Route::is('admin.issue.return') || request()->route('type') === 'issue-Return' ? 'active' : '' }}"
                                    href="{{ route('admin.issue.return') }}">
                                    <div class="sb-nav-link-icon icon_class">
                                        <i class="ph ph-arrow-counter-clockwise"></i>
                                    </div>
                                    <div class="title_class">Return Requisition</div>

                                </a>
                            @endif
                            @if (Helper::hasRight('issue.view'))
                                <a title="Replacement"
                                    class="nav-link {{ Route::is('admin.issue.replace') || request()->route('type') === 'issue-Replacement' ? 'active' : '' }}"
                                    href="{{ route('admin.issue.replace') }}">
                                    <div class="sb-nav-link-icon icon_class">
                                        <i class="ph-bold ph-swap"></i>
                                    </div>
                                    <div class="title_class">Replacement Requisition</div>

                                </a>
                            @endif
                            @if (Helper::hasRight('issue.view'))
                                <a title="Hiring Requisition"
                                    class="nav-link {{ Route::is('admin.issue.hiring-requisition') || request()->route('type') === 'issue-Hiring Requisition' ? 'active' : '' }}"
                                    href="{{ route('admin.issue.hiring-requisition') }}">
                                    <div class="sb-nav-link-icon icon_class">
                                        <i class="ph ph-briefcase"></i>
                                    </div>
                                    <div class="title_class">Hiring Requisition</div>

                                </a>
                            @endif


                        </nav>
                    </div>
                @endif

                {{-- Vendor & Organization Management --}}
                @if (Helper::hasRight('company.view'))
                    <a title="Vendor & Organization" class="nav-link collapsed" href="#"
                        data-bs-toggle="collapse" data-bs-target="#orgNav"
                        aria-expanded="@if (Route::is('companies.index')) true @else false @endif"
                        aria-controls="collapseLayouts">
                        <div class="sb-nav-link-icon icon_class">
                            <i class="ph ph-buildings"></i>
                        </div>

                        <div class="title_class">Vendor & Organization</div>
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse @if (Route::is('companies.index') || Route::is('departments.index') || Route::is('suppliers.index')) show @endif" id="orgNav"
                        aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav down">
                            @if (Helper::hasRight('issue.view'))
                                <a title="Companies"
                                    class="nav-link {{ Route::is('companies.index') ? 'active' : '' }}"
                                    href="{{ route('companies.index') }}">

                                    <div class="sb-nav-link-icon icon_class">
                                        <i class="ph ph-building-office"></i>
                                    </div>
                                    <div class="title_class">Companies</div>

                                </a>
                            @endif
                            @if (Helper::hasRight('company.view'))
                                <a title="Departments"
                                    class="nav-link {{ Route::is('departments.index') ? 'active' : '' }}"
                                    href="{{ route('departments.index') }}">
                                    <div class="sb-nav-link-icon icon_class">
                                        <i class="ph ph-bank"></i>
                                    </div>
                                    <div class="title_class">Departments</div>

                                </a>
                            @endif
                            @if (Helper::hasRight('company.view'))
                                <a title="Suppliers"
                                    class="nav-link {{ Route::is('suppliers.index') ? 'active' : '' }}"
                                    href="{{ route('suppliers.index') }}">
                                    <div class="sb-nav-link-icon icon_class">
                                        <i class="ph ph-warehouse"></i>
                                    </div>
                                    <div class="title_class">Suppliers</div>

                                </a>
                            @endif
                        </nav>
                    </div>
                @endif




                {{-- 
                @if (Helper::hasRight('equipments store.view'))
                    <a title="Equipments Store" class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                        data-bs-target="#jobNav"
                        aria-expanded="@if (Route::is('admin.equipments.stock.index')) true @else false @endif"
                        aria-controls="collapseLayouts">
                        <div class="sb-nav-link-icon icon_class">
                            <i class="ph-bold ph-wrench"></i>
                        </div>
                        <div class="title_class">Equipments Store</div>
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>

                    <div class="collapse @if (Route::is('admin.equipments.stock.index')) show @endif" id="jobNav"
                        aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav down">
                            @if (Helper::hasRight('Item-issued.view'))
                                <a title="Item Issued"
                                    class="nav-link {{ Route::is('admin.equipments.stock.index') ? 'active' : '' }}"
                                    href="{{ route('admin.equipments.stock.index') }}">
                                    <div class="sb-nav-link-icon icon_class">
                                        <i class="ph-bold ph-tray"></i>
                                    </div>
                                    <div class="title_class"> Item Issued </div>
                                </a>
                            @endif
                            @if (Helper::hasRight('Item-maintenance.view'))
                                <a title="Item Maintenance"
                                    class="nav-link {{ Route::is('admin.maintances.stock.index') ? 'active' : '' }}"
                                    href="{{ route('admin.maintenances.stock.index') }}">
                                    <div class="sb-nav-link-icon icon_class">
                                        <i class="ph-bold ph-paint-brush-broad"></i>
                                    </div>
                                    <div class="title_class"> Item Maintenance </div>
                                </a>
                            @endif
                        </nav>
                    </div>
                @endif --}}


                @if (Helper::hasRight('setting.view'))
                    <a title="Administration" class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                        data-bs-target="#setupNav"
                        aria-expanded="@if (Route::is('admin.role') ||
                                Route::is('admin.role.create') ||
                                Route::is('admin.role.edit') ||
                                Route::is('admin.role.right') ||
                                Route::is('admin.user.details') ||
                                Route::is('admin.driver') ||
                                Route::is('admin.driver.details') ||
                                Route::is('admin.dispatcher') ||
                                Route::is('admin.dispatcher.details') ||
                                Route::is('admin.user')) true @else false @endif"
                        aria-controls="collapseLayouts">
                        <div class="sb-nav-link-icon icon_class"><i class="ph-bold ph-users-three"></i></div>
                        <div class="title_class"> Administration</div>

                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse @if (Route::is('admin.role') ||
                            Route::is('admin.role.create') ||
                            Route::is('admin.role.edit') ||
                            Route::is('admin.role.right') ||
                            Route::is('admin.user.details') ||
                            Route::is('admin.driver') ||
                            Route::is('admin.driver.details') ||
                            Route::is('admin.dispatcher') ||
                            Route::is('admin.dispatcher.details') ||
                            Route::is('admin.user')) show @endif" id="setupNav"
                        aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav down">
                            @if (Helper::hasRight('role.view'))
                                <a title="Role Management"
                                    class="nav-link {{ Route::is('admin.role') || Route::is('admin.role.create') || Route::is('admin.role.edit') ? 'active' : '' }}"
                                    href="{{ route('admin.role') }}">
                                    <div class="sb-nav-link-icon icon_class">
                                        <i class="ph-bold ph-user-list"></i>
                                    </div>
                                    <div class="title_class"> Role Management</div>
                                </a>
                            @endif
                            @if (Helper::hasRight('right.view'))
                                <a title="Right Management"
                                    class="nav-link {{ Route::is('admin.role.right') ? 'active' : '' }}"
                                    href="{{ route('admin.role.right') }}">
                                    <div class="sb-nav-link-icon icon_class">
                                        <i class="ph-bold ph-user-check"></i>
                                    </div>
                                    <div class="title_class">Right Management</div>
                                </a>
                            @endif
                            @if (Helper::hasRight('user.view'))
                                <a title="User Management"
                                    class="nav-link {{ Route::is('admin.user') || Route::is('admin.user.details') ? 'active' : '' }}"
                                    href="{{ route('admin.user') }}">
                                    <div class="sb-nav-link-icon icon_class">
                                        <i class="ph-bold ph-users"></i>
                                    </div>
                                    <div class="title_class">User Management</div>
                                </a>
                            @endif
                        </nav>
                    </div>
                @endif

                @if (Helper::hasRight('workflow.edit'))
                    <a title="Workflow Setup"
                        class="nav-link {{ Route::is('workflow.setup.create') ? 'active' : '' }}"
                        href="{{ route('workflow.setup.create') }}">
                        <div class="sb-nav-link-icon icon_class"><i class="ph ph-git-branch"></i></div>
                        <div class="title_class">Workflow Setup</div>
                    </a>
                @endif

                @if (Helper::hasRight('printing.edit'))
                    <a title="Printing Price"
                        class="nav-link {{ Route::is('admin.printing.index') ? 'active' : '' }}"
                        href="{{ route('admin.printing.index') }}">
                        <div class="sb-nav-link-icon icon_class"><i class="ph ph-printer"></i></div>
                        <div class="title_class">Printing Price</div>
                    </a>
                @endif
                @if (Helper::hasRight('setting.view'))
                    <a title="Settings" class="nav-link {{ Route::is('admin.setting.general') ? 'active' : '' }}"
                        href="{{ route('admin.setting.general') }}">
                        <div class="sb-nav-link-icon icon_class"><i class="ph-bold ph-gear-six"></i></div>
                        <div class="title_class">Settings</div>
                    </a>
                @endif

                {{-- @if (Helper::hasRight('setting.view'))
                    <a class="nav-link collapsed text-white" href="#" data-bs-toggle="collapse"
                        data-bs-target="#settingNav"
                        aria-expanded="@if (Route::is('admin.setting.general') || Route::is('admin.setting.static.content') || Route::is('admin.setting.legal.content') || Route::is('admin.contact') || Route::is('admin.resource')) true @else false @endif"
                        aria-controls="collapseLayouts">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-gear"></i></div> Landing Page
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse @if (Route::is('admin.setting.general') || Route::is('admin.setting.static.content') || Route::is('admin.setting.legal.content') || Route::is('admin.contact') || Route::is('admin.resource')) show @endif" id="settingNav"
                        aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav down">
                            @if (Helper::hasRight('setting.general'))
                                <a class="nav-link {{ Route::is('admin.setting.general') ? 'active' : '' }}"
                                    href="{{ route('admin.setting.general') }}"><i
                                        class="fa-solid fa-angles-right ikon"></i> General Setting </a>
                            @endif

                            @if (Helper::hasRight('setting.static-content'))
                                <a class="nav-link {{ Route::is('admin.setting.static.content') ? 'active' : '' }}"
                                    href="{{ route('admin.setting.static.content') }}"><i
                                        class="fa-solid fa-angles-right ikon"></i> Static Content</a>
                            @endif

                            @if (Helper::hasRight('setting.legal-content'))
                                <a class="nav-link {{ Route::is('admin.setting.legal.content') ? 'active' : '' }}"
                                    href="{{ route('admin.setting.legal.content') }}"><i
                                        class="fa-solid fa-angles-right ikon"></i> Legal Content</a>
                            @endif

                            @if (Helper::hasRight('setting.general'))
                                <a class="nav-link {{ Route::is('admin.setting.general.page') ? 'active' : '' }}"
                                    href="{{ route('admin.setting.general.page') }}"><i
                                        class="fa-solid fa-angles-right ikon"></i> Landing Page Setting </a>
                            @endif

                            @if (Helper::hasRight('contact.view'))
                                <a class="nav-link {{ Route::is('admin.contact') ? 'active' : '' }}"
                                    href="{{ route('admin.contact') }}"><i class="fa-solid fa-angles-right ikon"></i>
                                    Contact Management
                                </a>
                            @endif

                            @if (Helper::hasRight('resource.view'))
                                <a class="nav-link {{ Route::is('admin.resource') ? 'active' : '' }}"
                                    href="{{ route('admin.resource') }}"><i
                                        class="fa-solid fa-angles-right ikon"></i>
                                    Resource Management
                                </a>
                            @endif
                        </nav>
                    </div>
                @endif --}}
            </div>
    </nav>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const el = document.querySelector(
            '.sb-nav-fixed #layoutSidenav #layoutSidenav_nav .sb-sidenav .sb-sidenav-menu'
        );

        if (el.scrollHeight > el.clientHeight) {
            el.classList.add('has-scrollbar');
        }
    });
</script>
