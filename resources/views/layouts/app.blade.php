<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CRM System') - {{ config('app.name', 'CRM System') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{
            --crm-primary:#0d6efd; --crm-primary-dark:#0a58ca; --crm-bg:#f4f7fb; --crm-sidebar:#0f172a; --crm-sidebar-hover:#1e293b; --crm-card:#ffffff; --crm-border:#e5e9f2; --crm-text:#1f2937; --crm-muted:#6b7280;
        }
        *{box-sizing:border-box}
        body{font-family:'Inter',sans-serif;background:var(--crm-bg);color:var(--crm-text);margin:0;}
        .app-shell{display:flex;min-height:100vh;}
        .sidebar{width:270px;background:linear-gradient(180deg,#0b1f3a 0%, #102a4c 100%);color:#dbe7ff;position:fixed;top:0;bottom:0;left:0;z-index:1030;overflow-y:auto;transition:all .25s ease;box-shadow:2px 0 12px rgba(15,23,42,.12);}
        .sidebar-brand{padding:1.25rem 1.25rem;display:flex;align-items:center;gap:.75rem;border-bottom:1px solid rgba(255,255,255,.08);color:#fff;text-decoration:none;}
        .brand-icon{width:40px;height:40px;border-radius:10px;background:linear-gradient(135deg,#3b82f6,#0d6efd);display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:#fff;flex-shrink:0;}
        .brand-text .title{font-weight:700;font-size:1.05rem;line-height:1.2;display:block;}
        .brand-text .sub{font-size:.72rem;color:#9fb6da;}
        .sidebar-nav{padding:1rem .75rem;}
        .nav-section{font-size:.68rem;text-transform:uppercase;letter-spacing:.08em;color:#8aa4c8;padding:.75rem .75rem .35rem;font-weight:700;}
        .sidebar .nav-link{color:#c7d8f2;padding:.7rem .9rem;border-radius:10px;display:flex;align-items:center;gap:.75rem;font-size:.9rem;font-weight:500;margin-bottom:2px;transition:all .15s;}
        .sidebar .nav-link i{font-size:1rem;width:20px;text-align:center;color:#8fb3e8;}
        .sidebar .nav-link:hover{background:rgba(255,255,255,.08);color:#fff;}
        .sidebar .nav-link.active{background:linear-gradient(135deg,#1d6fe8,#0d6efd);color:#fff;box-shadow:0 6px 14px rgba(13,110,253,.28);}
        .sidebar .nav-link.active i{color:#fff;}
        .main-wrap{margin-left:270px;flex:1;min-width:0;display:flex;flex-direction:column;}
        .topbar{background:#fff;border-bottom:1px solid var(--crm-border);padding:.85rem 1.5rem;position:sticky;top:0;z-index:1020;display:flex;align-items:center;justify-content:space-between;gap:1rem;}
        .topbar-left{display:flex;align-items:center;gap:1rem;}
        .page-title{font-size:1.15rem;font-weight:700;margin:0;color:#0f2746;}
        .breadcrumb{margin:0;font-size:.8rem;}
        .breadcrumb-item a{color:var(--crm-primary);text-decoration:none;}
        .topbar-right{display:flex;align-items:center;gap:.75rem;}
        .topbar-icon{width:40px;height:40px;border-radius:10px;border:1px solid var(--crm-border);background:#fff;color:#5b6b80;display:inline-flex;align-items:center;justify-content:center;position:relative;text-decoration:none;}
        .topbar-icon:hover{background:#f6f9fd;color:var(--crm-primary);}
        .notif-dot{position:absolute;top:6px;right:6px;width:8px;height:8px;background:#ef4444;border-radius:50%;border:2px solid #fff;}
        .user-menu{display:flex;align-items:center;gap:.65rem;padding:.35rem .5rem;border-radius:10px;border:1px solid var(--crm-border);background:#fff;}
        .user-menu img{width:36px;height:36px;border-radius:9px;object-fit:cover;}
        .user-meta .name{font-size:.85rem;font-weight:600;line-height:1.2;color:#183153;}
        .user-meta .role{font-size:.72rem;color:var(--crm-muted);}
        .content-area{padding:1.5rem;flex:1;}
        .page-header{display:flex;justify-content:space-between;align-items:flex-start;gap:1rem;margin-bottom:1.25rem;flex-wrap:wrap;}
        .page-header .subtitle{color:var(--crm-muted);margin:.25rem 0 0;font-size:.9rem;}
        .card{border:1px solid var(--crm-border);border-radius:14px;box-shadow:0 2px 8px rgba(15,23,42,.03);}
        .card-header{background:#fff;border-bottom:1px solid var(--crm-border);padding:1rem 1.25rem;font-weight:600;border-radius:14px 14px 0 0 !important;}
        .stat-card{padding:1.25rem;display:flex;align-items:center;gap:1rem;height:100%;}
        .stat-icon{width:52px;height:52px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;}
        .stat-icon.blue{background:#e8f1ff;color:#0d6efd;} .stat-icon.green{background:#e8f8ef;color:#198754;} .stat-icon.orange{background:#fff4e5;color:#f59e0b;} .stat-icon.red{background:#fdebec;color:#dc3545;} .stat-icon.cyan{background:#e7f7fb;color:#0dcaf0;} .stat-icon.purple{background:#f1ecff;color:#6f42c1;}
        .stat-label{font-size:.8rem;color:var(--crm-muted);margin-bottom:.2rem;font-weight:500;}
        .stat-value{font-size:1.55rem;font-weight:700;color:#102a4c;line-height:1.1;}
        .stat-meta{font-size:.75rem;color:#6b7280;margin-top:.35rem;}
        .btn-primary{background:var(--crm-primary);border-color:var(--crm-primary);}
        .btn-primary:hover{background:var(--crm-primary-dark);border-color:var(--crm-primary-dark);}
        .table{margin-bottom:0;}
        .table th{font-size:.78rem;text-transform:uppercase;letter-spacing:.04em;color:#5f6f82;font-weight:700;border-top:0;background:#f8fafc;padding:.9rem 1rem;white-space:nowrap;}
        .table td{padding:.9rem 1rem;vertical-align:middle;font-size:.9rem;}
        .badge-status{padding:.4rem .65rem;border-radius:8px;font-weight:600;font-size:.72rem;}
        .badge-new{background:#e8f1ff;color:#0d6efd;} .badge-contacted{background:#fff4e5;color:#d97706;} .badge-qualified{background:#e8f8ef;color:#198754;} .badge-converted{background:#dcfce7;color:#15803d;} .badge-lost,.badge-unqualified{background:#fdebec;color:#dc3545;}
        .badge-open,.badge-pending{background:#fff4e5;color:#d97706;} .badge-in_progress,.badge-active{background:#e8f1ff;color:#0d6efd;} .badge-won,.badge-completed,.badge-resolved,.badge-paid,.badge-accepted{background:#e8f8ef;color:#198754;} .badge-closed,.badge-cancelled,.badge-rejected,.badge-overdue,.badge-churned{background:#fdebec;color:#dc3545;} .badge-waiting,.badge-draft,.badge-sent,.badge-partially_paid{background:#f3f4f6;color:#4b5563;}
        .priority-low{color:#6b7280;} .priority-medium{color:#0d6efd;} .priority-high{color:#f59e0b;} .priority-urgent{color:#dc3545;}
        .avatar-sm{width:34px;height:34px;border-radius:9px;object-fit:cover;}
        .empty-state{padding:3rem 1.5rem;text-align:center;color:var(--crm-muted);}
        .empty-state i{font-size:2.5rem;color:#bfd3ee;margin-bottom:.75rem;display:block;}
        .form-label{font-weight:600;font-size:.85rem;color:#334155;}
        .form-control,.form-select{border-radius:10px;border-color:#d8e1ee;padding:.65rem .9rem;}
        .form-control:focus,.form-select:focus{border-color:#86b7fe;box-shadow:0 0 0 .2rem rgba(13,110,253,.08);}
        .filter-bar{background:#fff;border:1px solid var(--crm-border);border-radius:14px;padding:1rem;margin-bottom:1rem;}
        .table-responsive{border-radius:0 0 14px 14px;}
        .sidebar-toggle{display:none;}
        @media (max-width: 991.98px){
            .sidebar{transform:translateX(-100%);} .sidebar.show{transform:translateX(0);} .main-wrap{margin-left:0;} .sidebar-toggle{display:inline-flex;}
            .sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(15,23,42,.4);z-index:1025;} .sidebar-overlay.show{display:block;}
        }
        .kanban-board{display:flex;gap:1rem;overflow-x:auto;padding-bottom:.5rem;min-height:60vh;}
        .kanban-col{min-width:300px;width:300px;background:#eef3f9;border:1px solid #dde6f2;border-radius:14px;display:flex;flex-direction:column;}
        .kanban-col-header{padding:1rem;font-weight:700;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #dde6f2;}
        .kanban-col-body{padding:.75rem;min-height:120px;flex:1;}
        .kanban-card{background:#fff;border:1px solid #e5e9f2;border-radius:12px;padding:.9rem;margin-bottom:.75rem;box-shadow:0 1px 3px rgba(0,0,0,.04);cursor:grab;}
        .kanban-card:hover{box-shadow:0 6px 14px rgba(15,23,42,.08);}
        .kanban-card .title{font-weight:600;font-size:.9rem;color:#16345a;margin-bottom:.25rem;}
        .kanban-card .meta{font-size:.75rem;color:#6b7280;}
        .auth-wrap{min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#0b1f3a 0%,#163d6b 50%,#0d6efd 100%);padding:2rem;}
        .auth-card{width:100%;max-width:460px;background:#fff;border-radius:20px;box-shadow:0 20px 50px rgba(0,0,0,.2);overflow:hidden;}
        .auth-header{padding:2rem 2rem 1rem;text-align:center;}
        .auth-body{padding:0 2rem 2rem;}
        .auth-brand{width:58px;height:58px;border-radius:16px;background:linear-gradient(135deg,#3b82f6,#0d6efd);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.5rem;margin:0 auto 1rem;}
        .timeline{position:relative;padding-left:1.5rem;}
        .timeline::before{content:'';position:absolute;left:5px;top:4px;bottom:4px;width:2px;background:#dbe7f5;}
        .timeline-item{position:relative;padding-bottom:1.25rem;}
        .timeline-item::before{content:'';position:absolute;left:-1.5rem;top:4px;width:12px;height:12px;border-radius:50%;background:#0d6efd;border:2px solid #fff;box-shadow:0 0 0 2px #dbe7f5;}
        .timeline-item:last-child{padding-bottom:0;}
    </style>
    @stack('styles')
</head>
<body>
<div class="app-shell">
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <div class="brand-icon"><i class="bi bi-grid-1x2-fill"></i></div>
            <div class="brand-text">
                <span class="title">CRM System</span>
                <span class="sub">Sales & Customer Hub</span>
            </div>
        </a>
        <nav class="sidebar-nav">
            <div class="nav-section">Main</div>
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>

            <div class="nav-section">CRM</div>
            <a class="nav-link {{ request()->routeIs('leads.*') ? 'active' : '' }}" href="{{ route('leads.index') }}"><i class="bi bi-funnel"></i> Leads</a>
            <a class="nav-link {{ request()->routeIs('contacts.*') ? 'active' : '' }}" href="{{ route('contacts.index') }}"><i class="bi bi-person-lines-fill"></i> Contacts</a>
            <a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}"><i class="bi bi-people"></i> Customers</a>
            <a class="nav-link {{ request()->routeIs('companies.*') ? 'active' : '' }}" href="{{ route('companies.index') }}"><i class="bi bi-buildings"></i> Companies</a>

            <div class="nav-section">Sales</div>
            <a class="nav-link {{ request()->routeIs('deals.pipeline') ? 'active' : '' }}" href="{{ route('deals.pipeline') }}"><i class="bi bi-kanban"></i> Pipeline</a>
            <a class="nav-link {{ request()->routeIs('deals.index','deals.create','deals.edit','deals.show') ? 'active' : '' }}" href="{{ route('deals.index') }}"><i class="bi bi-briefcase"></i> Deals</a>
            <a class="nav-link {{ request()->routeIs('opportunities.*') ? 'active' : '' }}" href="{{ route('opportunities.index') }}"><i class="bi bi-bullseye"></i> Opportunities</a>
            <a class="nav-link {{ request()->routeIs('quotations.*') ? 'active' : '' }}" href="{{ route('quotations.index') }}"><i class="bi bi-file-earmark-text"></i> Quotations</a>
            <a class="nav-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}" href="{{ route('invoices.index') }}"><i class="bi bi-receipt"></i> Invoices</a>
            <a class="nav-link {{ request()->routeIs('products.*','product-categories.*') ? 'active' : '' }}" href="{{ route('products.index') }}"><i class="bi bi-box-seam"></i> Products</a>

            <div class="nav-section">Activities</div>
            <a class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}" href="{{ route('tasks.index') }}"><i class="bi bi-check2-square"></i> Tasks</a>
            <a class="nav-link {{ request()->routeIs('activities.*') ? 'active' : '' }}" href="{{ route('activities.index') }}"><i class="bi bi-activity"></i> Activities</a>
            <a class="nav-link {{ request()->routeIs('calendar.*') ? 'active' : '' }}" href="{{ route('calendar.index') }}"><i class="bi bi-calendar3"></i> Calendar</a>

            <div class="nav-section">Support</div>
            <a class="nav-link {{ request()->routeIs('tickets.*') ? 'active' : '' }}" href="{{ route('tickets.index') }}"><i class="bi bi-life-preserver"></i> Tickets</a>
            <a class="nav-link {{ request()->routeIs('email-templates.*') ? 'active' : '' }}" href="{{ route('email-templates.index') }}"><i class="bi bi-envelope-paper"></i> Email Templates</a>

            <div class="nav-section">Insights & Admin</div>
            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}"><i class="bi bi-graph-up-arrow"></i> Reports</a>
            @can('manage users')
            <a class="nav-link {{ request()->routeIs('users.*','roles.*','departments.*','teams.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><i class="bi bi-person-gear"></i> Users & Roles</a>
            @endcan
            @can('manage settings')
            <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.index') }}"><i class="bi bi-gear"></i> Settings</a>
            @endcan
            @can('view audit logs')
            <a class="nav-link {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}" href="{{ route('audit-logs.index') }}"><i class="bi bi-shield-check"></i> Audit Logs</a>
            @endcan
        </nav>
    </aside>

    <div class="main-wrap">
        <header class="topbar">
            <div class="topbar-left">
                <button class="topbar-icon sidebar-toggle" onclick="toggleSidebar()" type="button"><i class="bi bi-list"></i></button>
                <div>
                    <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            @yield('breadcrumb')
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="topbar-right">
                <a href="{{ route('notifications.index') }}" class="topbar-icon" title="Notifications">
                    <i class="bi bi-bell"></i>
                    @if(auth()->user()->unreadNotifications->count() > 0)<span class="notif-dot"></span>@endif
                </a>
                <div class="dropdown">
                    <a href="#" class="user-menu text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ auth()->user()->avatar_url }}" alt="avatar">
                        <div class="user-meta d-none d-md-block">
                            <div class="name">{{ auth()->user()->name }}</div>
                            <div class="role">{{ auth()->user()->roles->pluck('name')->first() ?? 'User' }}</div>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="{{ route('settings.index') }}"><i class="bi bi-gear me-2"></i>Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">@csrf
                                <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="content-area">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show"><i class="bi bi-exclamation-circle me-2"></i>{{ session('warning') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle me-2"></i>Please fix the following errors:</div>
                    <ul class="mb-0 ps-3">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
        <footer class="px-4 py-3 text-muted small border-top bg-white">
            <div class="d-flex justify-content-between flex-wrap gap-2">
                <span>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
                <span>Built with Laravel &amp; Bootstrap</span>
            </div>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
<script>
function toggleSidebar(){document.getElementById('sidebar').classList.toggle('show');document.getElementById('sidebarOverlay').classList.toggle('show');}
function confirmDelete(formId, name){ if(confirm('Are you sure you want to delete "' + name + '"? This action cannot be undone.')){ document.getElementById(formId).submit(); } }
</script>
@stack('scripts')
</body>
</html>