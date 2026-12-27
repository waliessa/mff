<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 5 Showcase - {{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/bootstrap.css', 'resources/js/bootstrap.js'])
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                <span class="badge bg-light text-primary me-2">MFF</span> Fatima Foundation
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">Tailwind Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ url('/bootstrap-demo') }}">Bootstrap 5 Demo</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    @auth
                        <a href="{{ url('/cms_admin_access/profile') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white me-2">
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="rounded-circle" style="width: 28px; height: 28px; object-fit: cover;">
                            <span class="small">{{ auth()->user()->name }}</span>
                        </a>
                    @endauth
                    <a href="{{ url('/cms_admin_access') }}" class="btn btn-warning fw-semibold">
                        Filament Admin &rarr;
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="p-5 mb-4 bg-white rounded-3 shadow-sm border">
            <div class="container-fluid py-2">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="badge bg-success">Bootstrap v5.3.8 Active</span>
                    <span class="badge bg-info text-dark">Popper.js Bundled</span>
                    <span class="badge bg-secondary">Vite Integrated</span>
                </div>
                <h1 class="display-6 fw-bold">Bootstrap 5 Component Showcase</h1>
                <p class="col-md-9 fs-5 text-muted">
                    This page demonstrates native Bootstrap 5 components loaded through Vite with dedicated asset isolation. 
                    Styles and JavaScript plugins execute without interfering with Tailwind CSS or Filament Administration.
                </p>
                <div class="d-flex gap-2 flex-wrap mt-3">
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#demoModal">
                        Launch Bootstrap Modal
                    </button>
                    <!-- Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            Bootstrap Dropdown Menu
                        </button>
                        <ul class="dropdown-menu">
                            <li><h6 class="dropdown-header">Access Links</h6></li>
                            <li><a class="dropdown-item" href="{{ url('/cms_admin_access') }}">Filament Admin Panel</a></li>
                            <li><a class="dropdown-item" href="{{ url('/') }}">Tailwind CSS Home</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><span class="dropdown-item-text text-muted small">Status: Fully Operational</span></li>
                        </ul>
                    </div>
                    <!-- Tooltip Button -->
                    <button type="button" class="btn btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Bootstrap 5 Tooltip with Popper.js!">
                        Hover For Tooltip
                    </button>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <!-- Card 1 -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-header bg-primary text-white fw-bold">
                        RBAC Architecture
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Spatie Permissions</h5>
                        <p class="card-text text-muted">
                            Complete role-based access control with Super Admin gate bypass, granular abilities, and database-driven assignment.
                        </p>
                    </div>
                    <div class="card-footer bg-transparent border-0 pt-0">
                        <span class="badge bg-primary-subtle text-primary">5 Core Roles</span>
                        <span class="badge bg-success-subtle text-success">15+ Permissions</span>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-header bg-success text-white fw-bold">
                        Filament Admin
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Latest Stable Release</h5>
                        <p class="card-text text-muted">
                            Clean admin interface with User, Role, and Permission resources, filters, policies, and account status management.
                        </p>
                    </div>
                    <div class="card-footer bg-transparent border-0 pt-0">
                        <span class="badge bg-warning-subtle text-warning">Path: /admin</span>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-header bg-dark text-white fw-bold">
                        Asset Pipeline
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Tailwind & Bootstrap</h5>
                        <p class="card-text text-muted">
                            Multi-entry Vite build isolating Tailwind CSS v4 and Bootstrap 5 so developers can pick either toolkit per template.
                        </p>
                    </div>
                    <div class="card-footer bg-transparent border-0 pt-0">
                        <span class="badge bg-info-subtle text-info">Vite 8 Multi-Entry</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Accordion Collapse Demo -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white fw-bold">
                Interactive Accordion (Bootstrap Collapse JS)
            </div>
            <div class="card-body p-0">
                <div class="accordion accordion-flush" id="bootstrapAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                How is CSS conflict avoided between Tailwind and Bootstrap?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#bootstrapAccordion">
                            <div class="accordion-body text-muted">
                                We separated entry points in <code>vite.config.js</code>: <code>resources/css/app.css</code> loads Tailwind CSS v4, while <code>resources/css/bootstrap.css</code> loads Bootstrap 5. Blade templates include only the stylesheet needed, preventing Tailwind Preflight and Bootstrap Reboot from overriding one another. Filament administers its own encapsulated assets.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                How is the Super Admin role protected?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#bootstrapAccordion">
                            <div class="accordion-body text-muted">
                                <code>AppServiceProvider</code> implements a global <code>Gate::before</code> interceptor giving the Super Admin role unrestricted authorization. Furthermore, <code>UserPolicy</code> and <code>RolePolicy</code> explicitly protect the Super Admin role and users from being accidentally deleted or modified by non-super-admins.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alerts -->
        <div class="alert alert-success d-flex align-items-center" role="alert">
            <div>
                <strong>System Ready:</strong> Filament panel, Spatie permissions, Tailwind v4, and Bootstrap 5 are all compiled, tested, and ready for production.
            </div>
        </div>
    </div>

    <!-- Bootstrap Modal Demo -->
    <div class="modal fade" id="demoModal" tabindex="-1" aria-labelledby="demoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="demoModalLabel">Bootstrap 5 Modal Component</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Bootstrap 5 JavaScript components and modals work cleanly through Vite with Popper.js integration!</p>
                    <div class="alert alert-primary mb-0 small">
                        <strong>Default Admin:</strong> admin@example.com / password
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <a href="{{ url('/cms_admin_access') }}" class="btn btn-primary">Go to Filament Admin</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
