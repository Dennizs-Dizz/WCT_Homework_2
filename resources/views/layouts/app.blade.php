<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Books') · Seanlong's Library</title>

    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --ink: #12263a;
            --ink-soft: #1d3b57;
            --teal: #1f7a8c;
            --marigold: #f2a93b;
            --paper: #eef1f6;
            --line: #d9dee8;
            --bs-body-font-family: 'Source Sans 3', system-ui, sans-serif;
            --bs-body-bg: var(--paper);
            --bs-body-color: #1c2a39;
            --bs-link-color: var(--teal);
        }
        h1, h2, h3, .brand { font-family: 'Bricolage Grotesque', 'Source Sans 3', sans-serif; }

        .shell { min-height: 100vh; }
        .side {
            width: 232px; flex-shrink: 0;
            background: var(--ink); color: #c9d6e3;
            padding: 1.5rem 1rem; position: sticky; top: 0; height: 100vh;
        }
        .brand { color: #fff; font-size: 1.35rem; font-weight: 700; padding: 0 .75rem 1.5rem; display: block; text-decoration: none; }
        .brand i { color: var(--marigold); margin-right: .4rem; }
        .side .nav-link {
            color: #c9d6e3; border-radius: 8px; padding: .6rem .75rem;
            display: flex; align-items: center; gap: .65rem; font-weight: 500;
        }
        .side .nav-link:hover { background: var(--ink-soft); color: #fff; }
        .side .nav-link.active { background: var(--marigold); color: var(--ink); }
        .side-foot { position: absolute; bottom: 1.25rem; left: 1.75rem; font-size: .8rem; color: #7f93a8; }

        .main { flex: 1; min-width: 0; padding: 2rem clamp(1rem, 3vw, 2.5rem); }
        .page-title { display: flex; align-items: center; gap: .75rem; font-size: 1.9rem; margin: 0; }
        .count-pill { font-family: 'Source Sans 3', sans-serif; font-size: .95rem; font-weight: 600; background: var(--ink); color: #fff; border-radius: 999px; padding: .1rem .7rem; }

        .panel { background: #fff; border: 1px solid var(--line); border-radius: 14px; }
        .btn-brand { background: var(--teal); border-color: var(--teal); color: #fff; font-weight: 600; }
        .btn-brand:hover { background: #17606f; border-color: #17606f; color: #fff; }
        .btn-marigold { background: var(--marigold); border-color: var(--marigold); color: var(--ink); font-weight: 600; }
        .btn-marigold:hover { background: #e39a29; border-color: #e39a29; color: var(--ink); }

        .table > :not(caption) > * > * { padding: .85rem 1rem; }
        .table thead th { font-size: .85rem; color: #5b6b7d; font-weight: 600; background: #f6f8fb; border-bottom: 1px solid var(--line); }
        .table tbody tr:hover { background: #f8fafc; }
        .isbn, .code { font-variant-numeric: tabular-nums; color: #5b6b7d; }
        .book-title { font-weight: 600; }
        .book-author { font-size: .85rem; color: #6a7a8b; }

        .chip { display: inline-block; font-size: .78rem; font-weight: 600; padding: .15rem .6rem; border-radius: 6px; background: #e4eef1; color: #17606f; }
        .stock { display: inline-flex; align-items: center; gap: .35rem; font-size: .8rem; font-weight: 600; padding: .2rem .65rem; border-radius: 999px; }
        .stock::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
        .stock-ok  { background: #dff3e8; color: #1b7a47; }
        .stock-low { background: #fdf0d3; color: #94610a; }
        .stock-out { background: #fde1e1; color: #b3261e; }

        .icon-btn { width: 34px; height: 34px; padding: 0; display: inline-grid; place-items: center; border-radius: 8px; border: 1px solid var(--line); background: #fff; color: #51606f; }
        .icon-btn:hover { background: #f1f4f8; color: var(--ink); }
        .icon-btn.danger { color: #b3261e; }
        .icon-btn.danger:hover { background: #fde1e1; border-color: #f4b9b6; }

        .form-control, .form-select { border-color: #cdd5e0; }
        .form-control:focus, .form-select:focus { border-color: var(--teal); box-shadow: 0 0 0 .2rem rgba(31,122,140,.18); }
        .form-label { font-weight: 600; font-size: .92rem; }
        .req { color: #b3261e; }

        .pagination { --bs-pagination-active-bg: var(--ink); --bs-pagination-active-border-color: var(--ink); --bs-pagination-color: var(--ink); margin: 0; }

        .empty { padding: 3rem 1rem; text-align: center; color: #6a7a8b; }

        @media (max-width: 991.98px) {
            .shell { flex-direction: column; }
            .side { width: 100%; height: auto; position: static; padding: .75rem 1rem; display: flex; align-items: center; gap: 1rem; }
            .brand { padding: 0; }
            .side nav { flex-direction: row !important; }
            .side-foot { display: none; }
        }
    </style>
</head>
<body>
<div class="d-flex shell">
    <aside class="side">
        <a href="{{ route('books.index') }}" class="brand"><i class="bi bi-bookmarks-fill"></i>Seanlong's Library</a>
        <nav class="nav flex-column gap-1">
            <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}">
                <i class="bi bi-book"></i> Books
            </a>
            <a class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}" href="{{ route('members.index') }}">
                <i class="bi bi-people"></i> Members
            </a>
        </nav>
        <div class="side-foot">Web &amp; Cloud Technology</div>
    </aside>

    <main class="main">
        @if (session('success'))
            <div class="alert alert-success d-flex align-items-center alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
