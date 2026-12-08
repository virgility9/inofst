<?php
// Shared sidebar. Requires auth.php. Set $active_nav before including:
// 'inventory', 'archive', 'users' or 'logs'.
$role = current_role();
?>
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-mark">IN</div>
        <div>
            <div class="sidebar-name">INOFST</div>
            <div class="sidebar-sub">Inventory of Stacks</div>
        </div>
    </div>
    <nav>
        <a href="<?= dashboard_url() ?>" class="<?= ($active_nav ?? '') === 'inventory' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
            Inventory
        </a>
        <?php if ($role === ROLE_ADMIN || $role === ROLE_STOCK_MANAGER): ?>
            <a href="archive.php" class="<?= ($active_nav ?? '') === 'archive' ? 'active' : '' ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="5" x="2" y="3" rx="1"/><path d="M4 8v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8"/><path d="M10 12h4"/></svg>
                Archive
            </a>
        <?php endif; ?>
        <?php if ($role === ROLE_ADMIN): ?>
            <a href="users.php" class="<?= ($active_nav ?? '') === 'users' ? 'active' : '' ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                Users
            </a>
            <a href="log_history.php" class="<?= ($active_nav ?? '') === 'logs' ? 'active' : '' ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6h13"/><path d="M8 12h13"/><path d="M8 18h13"/><path d="M3 6h.01"/><path d="M3 12h.01"/><path d="M3 18h.01"/></svg>
                User Log
            </a>
        <?php endif; ?>
    </nav>
</aside>
