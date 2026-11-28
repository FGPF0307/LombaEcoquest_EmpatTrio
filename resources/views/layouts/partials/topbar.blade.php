<header class="topbar">
    <button class="sidebar-toggle" onclick="toggleSidebar()">&#9776;</button>
    <div class="topbar-right">
        <span>{{ auth()->user()->name ?? 'Admin' }}</span>
    </div>
</header>
