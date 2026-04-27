<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . '/../../../config/database.php';
    require_once __DIR__ . "/../../../app/Controllers/MenuController.php";

    $menuController = new MenuController($pdo);
    $menus = $menuController->getMenus();

    $currentUri = $_SERVER['REQUEST_URI'];
    $isPublicDir = strpos($currentUri, '/public/') !== false;
    $publicPath  = $isPublicDir ? "" : (strpos($currentUri, '/app/Views/') !== false ? "../../public/" : "");
    $viewsPath   = $isPublicDir ? "../app/Views/" : "";

    // Generate initials from username for avatar
    $username   = $_SESSION['username'] ?? '';
    $initials   = strtoupper(substr($username, 0, 2));
?>
<style>
    *, *::before, *::after { box-sizing: border-box; }

    .site-header {
        background: #fff;
        border-bottom: 1px solid #e8e8e8;
        position: sticky;
        top: 0;
        z-index: 1000;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .nav-inner {
        max-width: 1080px;
        margin: 0 auto;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 24px;
    }

    /* Brand */
    .nav-brand {
        font-size: 15px;
        font-weight: 600;
        color: #111;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 7px;
        letter-spacing: 0.02em;
        flex-shrink: 0;
    }
    .nav-brand-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #2563eb;
        display: inline-block;
    }
    .nav-brand span { color: #2563eb; }

    /* Nav links */
    .nav-links {
        display: flex;
        align-items: center;
        gap: 2px;
        list-style: none;
        margin: 0;
        padding: 0;
    }
    .nav-links a {
        font-size: 13.5px;
        color: #666;
        text-decoration: none;
        padding: 6px 12px;
        border-radius: 7px;
        transition: background 0.15s, color 0.15s;
        font-weight: 400;
        white-space: nowrap;
    }
    .nav-links a:hover {
        background: #f5f4f0;
        color: #111;
    }
    .nav-links a.active {
        color: #111;
        font-weight: 500;
    }

    /* Right side */
    .nav-right {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }
    .nav-dropdown { position: relative; }
    .nav-user-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f5f4f0;
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 13px;
        font-weight: 500;
        color: #111;
        cursor: pointer;
        font-family: inherit;
        transition: background 0.15s;
    }
    .nav-user-btn:hover { background: #eeede9; }
    .nav-avatar {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #EEEDFE;
        color: #3C3489;
        font-size: 10px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .nav-chevron {
        width: 12px;
        height: 12px;
        opacity: 0.4;
        transition: transform 0.18s;
    }
    .nav-dropdown:hover .nav-chevron { transform: rotate(180deg); }

    .nav-dropdown-menu {
        display: none;
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        background: #fff;
        border: 1px solid #e5e5e5;
        border-radius: 10px;
        min-width: 185px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        list-style: none;
        z-index: 1;
        padding: 10px;
        margin: 0;
    }
    .nav-dropdown:hover .nav-dropdown-menu { 
        display: block; 
    }
    .dropdown-link {
        display: block;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        font-size: 13px;
        color: #555;
        text-decoration: none;
        transition: background 0.12s, color 0.12s;
    }
    .dropdown-link:hover { background: #f5f4f0; color: #111; }
    .dropdown-link svg { width: 14px; height: 14px; opacity: 0.55; flex-shrink: 0; }
    .dropdown-link.sign-out { color: #b91c1c; }
    .dropdown-link.sign-out svg { opacity: 1; }

    .dropdown-divider {
        height: 1px;
        background: #f0f0f0;
        margin: 4px 0;
    }

    /* Login button */
    .nav-login-btn {
        background: #111;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 8px 20px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        font-family: inherit;
        text-decoration: none;
        transition: background 0.15s;
        display: inline-block;
    }
    .nav-login-btn:hover { background: #333; color: #fff; }

    /* Mobile toggle */
    .nav-toggle {
        display: none;
        background: none;
        border: 1px solid #e5e5e5;
        border-radius: 7px;
        padding: 6px 10px;
        cursor: pointer;
        color: #555;
    }

    @media (max-width: 768px) {
        .nav-links { display: none; }
        .nav-toggle { display: flex; align-items: center; }
        .nav-links.open {
            display: flex;
            flex-direction: column;
            position: absolute;
            top: 54px;
            left: 0;
            right: 0;
            background: #fff;
            border-bottom: 1px solid #e8e8e8;
            padding: 8px 16px 12px;
            gap: 2px;
        }
        .nav-links.open a { width: 100%; }
    }
</style>
<header class="site-header">
    <div class="nav-inner">

        <!-- Brand -->
        <a class="nav-brand" href="<?= $publicPath ?>index.php">
            <span class="nav-brand-dot"></span>
            <span>CMS</span>
        </a>

        <!-- Nav links -->
        <ul class="nav-links" id="navLinks">
            <?php foreach ($menus as $m): ?>
                <?php if (in_array($m['title'], ['Manage Menu', 'Logout'])) continue; ?>
                <?php
                    $isHome = strtolower(trim($m['title'])) === 'home' || $m['id'] == 1;
                    $link   = $publicPath . "index.php";
                    if (!$isHome) {
                        if (!empty($m['link']) && filter_var($m['link'], FILTER_VALIDATE_URL)) {
                            $link = $m['link'];
                        } else {
                            $link = $publicPath . "page.php?id=" . $m['id'];
                        }
                    }
                    $isActive = $isHome && (strpos($currentUri, 'index.php') !== false || substr($currentUri, -1) === '/');
                ?>
                <li>
                    <a href="<?= htmlspecialchars($link) ?>" <?= $isActive ? 'class="active"' : '' ?>>
                        <?= htmlspecialchars($m['title']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <!-- Right -->
        <div class="nav-right">
            <?php if (isset($_SESSION['username'])): ?>
                <div class="nav-dropdown">
                    <button class="nav-user-btn" type="button">
                        <div class="nav-avatar"><?= htmlspecialchars($initials) ?></div>
                        <?= htmlspecialchars($_SESSION['username']) ?>
                        <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>

                    <div class="nav-dropdown-menu">
                        <a class="dropdown-link" href="<?= $viewsPath ?>dashboard.php">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                                <rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/>
                            </svg>
                            Dashboard
                        </a>

                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <a class="dropdown-link" href="<?= $viewsPath ?>menuManage.php">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/>
                                    <line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/>
                                    <line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>
                                </svg>
                                Manage menus
                            </a>
                        <?php endif; ?>

                        <div class="dropdown-divider"></div>

                        <a class="dropdown-link sign-out" href="<?= $viewsPath ?>logout.php">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                <polyline points="16 17 21 12 16 7"/>
                                <line x1="21" y1="12" x2="9" y2="12"/>
                            </svg>
                            Sign out
                        </a>
                    </div>
                </div>

            <?php else: ?>
                <a class="nav-login-btn" href="<?= $viewsPath ?>login.php">Login</a>
            <?php endif; ?>

            <!-- Mobile toggle -->
            <button class="nav-toggle" onclick="document.getElementById('navLinks').classList.toggle('open')" aria-label="Toggle menu">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>
        </div>

    </div>
</header>