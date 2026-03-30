<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <link rel="stylesheet" href="/dist/css/layout.css">
</head>
<body>

<div class="dashboard">

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <h2>{{auth()->user()->name}}</h2>
        <ul class="sidebar-menu">
            <li>
                <a href="https://waelabokhzam.github.io/wael_abo_khzam/" target="_blank">
                    <span class="icon w-icon">W</span>
                    <span class="text">Designed by Wael</span>
                </a>
            </li>
        @if (auth()->user()->role == "owner")
            
            <li class=" @if (Request::segment(2) == 'dashboard') active @endif ">
              <a href="{{ url('owner/dashboard') }}">
                  <span class="icon">🏠</span>
                  <span class="text">Dashboard</span>
              </a>
            </li>
            <li class=" @if (Request::segment(2) == 'indicator') active @endif ">
              <a href="{{ url('owner/indicator/list') }}">
                  <span class="icon">📊</span>
                  <span class="text">My Indicators</span>
              </a>
            </li>
            <li class=" @if (Request::segment(2) == 'indicator_deadline') active @endif ">
              <a href="{{ url('owner/indicator_deadline/list') }}">
                  <span class="icon">⏰ </span>
                  <span class="text">Indicator Due Soon</span>
              </a>
            </li>
             <li class=" @if (Request::segment(2) == 'new_assign') active @endif ">
              <a href="{{ url('owner/new_assign/indicator') }}">
                  <span class="icon">➕</span>
                  <span class="text">Assigned Indicators</span>
              </a>
            </li>
            <li class=" @if (Request::segment(2) == 'progress_indicator') active @endif ">
              <a href="{{ url('owner/progress_indicator/list') }}">
                  <span class="icon">⏳</span>
                  <span class="text">progress Indicators</span>
              </a>
            </li>
            
            <li class=" @if (Request::segment(2) == 'review_indicator') active @endif ">
              <a href="{{ url('owner/review_indicator/list') }}">
                  <span class="icon">📝</span>
                  <span class="text">Under Review</span>
              </a>
            </li>
            <li class=" @if (Request::segment(2) == 'completed_indicator') active @endif ">
              <a href="{{ url('owner/completed_indicator/list') }}">
                  <span class="icon">✔️</span>
                  <span class="text">Completed Indicators</span>
              </a>
            </li>
            <li class=" @if (Request::segment(2) == 'expired_indicator') active @endif ">
              <a href="{{ url('owner/expired_indicator/list') }}">
                  <span class="icon">⛔</span>
                  <span class="text">Indicator Expired</span>
              </a>
            </li>
            
        @endif
        @if (auth()->user()->role == "admin")
            
            <li class=" @if (Request::segment(2) == 'dashboard') active @endif ">
              <a href="{{ url('admin/dashboard') }}">
                  <span class="icon">🏠</span>
                  <span class="text">Dashboard</span>
              </a>
            </li>
            <li class=" @if (Request::segment(2) == 'users') active @endif ">
              <a href="{{ url('admin/users/list') }}">
                  <span class="icon">👤</span>
                  <span class="text">Users</span>
              </a>
            </li>
             <li class=" @if (Request::segment(2) == 'indicator') active @endif ">
              <a href="{{ url('admin/indicator/list') }}">
                  <span class="icon">📊</span>
                  <span class="text">All Indicators</span>
              </a>
            </li>
            <li class=" @if (Request::segment(2) == 'indicator_deadline') active @endif ">
              <a href="{{ url('admin/indicator_deadline/list') }}">
                  <span class="icon">⏰ </span>
                  <span class="text">Indicator Due Soon</span>
              </a>
            </li>
            <li class=" @if (Request::segment(2) == 'indicator_is_progress') active @endif ">
              <a href="{{ url('admin/indicator_is_progress/list') }}">
                  <span class="icon">⏳</span>
                  <span class="text">Progress Indicators </span>
              </a>
            </li>
            <li class=" @if (Request::segment(2) == 'indicator_not_started') active @endif ">
              <a href="{{ url('admin/indicator_not_started/list') }}">
                  <span class="icon">⏸️</span>
                  <span class="text">Not Started Indicators</span>
              </a>
            </li>
            <li class=" @if (Request::segment(2) == 'indicator_completed') active @endif ">
              <a href="{{ url('admin/indicator_completed/list') }}">
                  <span class="icon">✔️</span>
                  <span class="text">Completed Indicators </span>
              </a>
            </li>
            <li class=" @if (Request::segment(2) == 'indicator_under_review') active @endif ">
              <a href="{{ url('admin/indicator_under_review/list') }}">
                  <span class="icon">📝</span>
                  <span class="text">Under Review Indicators </span>
              </a>
            </li>
            <li class=" @if (Request::segment(2) == 'indicator_approved') active @endif ">
              <a href="{{ url('admin/indicator_approved/list') }}">
                  <span class="icon">✔✔</span>
                  <span class="text">Approved Indicators</span>
              </a>
            </li>
              <li class=" @if (Request::segment(2) == 'indicator_rejected') active @endif ">
              <a href="{{ url('admin/indicator_rejected/list') }}">
                  <span class="icon">❌</span>
                  <span class="text">Rejected Indicators</span>
              </a>
            </li>
            <li class=" @if (Request::segment(2) == 'indicator_expired') active @endif ">
              <a href="{{ url('admin/indicator_expired/list') }}">
                  <span class="icon">⛔</span>
                  <span class="text">Indicator Expired</span>
              </a>
            </li>
          @endif

          @if (auth()->user()->role == "reviewer")
            
            <li class=" @if (Request::segment(2) == 'dashboard') active @endif ">
              <a href="{{ url('reviewer/dashboard') }}">
                  <span class="icon">🏠</span>
                  <span class="text">Dashboard</span>
              </a>
            </li>
            <li class=" @if (Request::segment(2) == 'indicator') active @endif ">
              <a href="{{ url('reviewer/indicator/list') }}">
                  <span class="icon">📊</span>
                  <span class="text">My Indicators</span>
              </a>
            </li>
            <li class=" @if (Request::segment(2) == 'indicator_deadline') active @endif ">
              <a href="{{ url('reviewer/indicator_deadline/list') }}">
                  <span class="icon">⏰ </span>
                  <span class="text">Indicator Due Soon</span>
              </a>
            </li>
            <li class=" @if (Request::segment(2) == 'indicator_under_review') active @endif ">
              <a href="{{ url('reviewer/indicator_under_review/list') }}">
                  <span class="icon">📝</span>
                  <span class="text">Under Review Indicators </span>
              </a>
            </li>
            <li class=" @if (Request::segment(2) == 'indicator_not_started') active @endif ">
              <a href="{{ url('reviewer/indicator_not_started/list') }}">
                  <span class="icon">⏸️</span>
                  <span class="text">not Started Indicators </span>
              </a>
            </li>
            <li class=" @if (Request::segment(2) == 'approved_indicator') active @endif ">
              <a href="{{ url('reviewer/approved_indicator/list') }}">
                  <span class="icon">✔️</span>
                  <span class="text">Approved Indicators</span>
              </a>
            </li>
              <li class=" @if (Request::segment(2) == 'rejected_indicator') active @endif ">
              <a href="{{ url('reviewer/rejected_indicator/list') }}">
                  <span class="icon">❌</span>
                  <span class="text">Rejected Indicators</span>
              </a>
            </li>
              <li class=" @if (Request::segment(2) == 'indicator_expired') active @endif ">
              <a href="{{ url('reviewer/indicator_expired/list') }}">
                  <span class="icon">⛔</span>
                  <span class="text">Indicator Expired</span>
              </a>
            </li>
        @endif
          <li>
              <a href="{{ url('logout') }}">
                  <span class="icon">↪️</span>
                  <span class="text">Logout</span>
              </a>
            </li>
        </ul>

    </aside>

    <!-- Main Content -->
    <main class="main" id="main">
        <button class="toggle-btn" onclick="toggleSidebar()">☰</button>
        @yield('content')
    </main>

</div>

<script src="/dist/js/layout.js"></script>
</body>
</html>
