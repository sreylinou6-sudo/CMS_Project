<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $currentUri  = $_SERVER['REQUEST_URI'];
    $isPublicDir = strpos($currentUri, '/public/') !== false;
    $publicPath  = $isPublicDir ? "" : (strpos($currentUri, '/app/Views/') !== false ? "../../public/" : "");
    $viewsPath   = $isPublicDir ? "../app/Views/" : "";
?>
<style>
    .site-footer {
        background: #fff;
        border-top: 1px solid #e8e8e8;
        padding: 36px 28px 24px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        margin-top: 56px;
    }
    .site-footer .footer-inner {
        max-width: 1080px;
        margin: 0 auto;
    }
    .site-footer .footer-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 24px;
        padding-bottom: 28px;
        border-bottom: 1px solid #f0f0f0;
    }
    .site-footer .footer-brand {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 15px;
        font-weight: 600;
        color: #111;
        text-decoration: none;
        letter-spacing: 0.02em;
    }
    .site-footer .footer-brand-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #2563eb;
        display: inline-block;
        flex-shrink: 0;
    }
    .site-footer .footer-brand span { 
        color: #2563eb; 
    }
    .site-footer .footer-tagline {
        font-size: 13px;
        color: #aaa;
        margin-top: 8px;
        line-height: 1.55;
    }
    .site-footer .footer-links {
        display: flex;
        gap: 40px;
    }

    .site-footer .footer-link-title {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #888;
        margin-bottom: 12px;
    }
    .site-footer .footer-link-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .site-footer .footer-link-list a {
        font-size: 13.5px;
        color: #999;
        text-decoration: none;
        transition: color 0.15s;
    }
    .site-footer .footer-link-list a:hover { 
        color: #111; 
    }
    .site-footer .footer-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 20px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .site-footer .footer-copy {
        font-size: 13px;
        color: #aaa;
        margin: 0;
    }
    .site-footer .footer-copy strong {
        color: #666;
        font-weight: 500;
    }
    .site-footer .footer-socials { display: flex; gap: 8px; }

    .site-footer .social-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid #e8e8e8;
        background: #f5f4f0;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.15s, border-color 0.15s;
        text-decoration: none;
        color: #666;
    }
    .site-footer .social-btn:hover { background: #fff; border-color: #ccc; color: #111; }
    .site-footer .social-btn svg { width: 14px; height: 14px; }

    @media (max-width: 640px) {
        .site-footer .footer-top { flex-direction: column; }
        .site-footer .footer-links { flex-wrap: wrap; gap: 24px; }
        .site-footer .footer-bottom { flex-direction: column; align-items: flex-start; }
    }
</style>

<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-top">
            <div>
                <a class="footer-brand" href="<?= $publicPath ?>index.php">
                    <span class="footer-brand-dot"></span>
                    <span>CMS</span>
                </a>
                <p class="footer-tagline">A modern platform for publishing<br>and managing content.</p>
            </div>
            <div class="footer-links">
                <div>
                    <div class="footer-link-title">Site</div>
                    <ul class="footer-link-list">
                        <li><a href="<?= $publicPath ?>index.php">Home</a></li>
                        <li><a href="<?= $publicPath ?>index.php#feed">Articles</a></li>
                        <li><a href="<?= $publicPath ?>page.php?id=2">About</a></li>
                        <li><a href="<?= $publicPath ?>page.php?id=3">Contact</a></li>
                        <li><a href="<?= $publicPath ?>page.php?id=4">Gallery</a></li>
                    </ul>
                </div>
                <div>
                    <div class="footer-link-title">Admin</div>
                    <ul class="footer-link-list">
                        <?php if (isset($_SESSION['username'])): ?>
                            <li><a href="<?= $viewsPath ?>dashboard.php">Dashboard</a></li>
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                <li><a href="<?= $viewsPath ?>menuManage.php">Manage menus</a></li>
                            <?php endif; ?>
                            <li><a href="<?= $viewsPath ?>logout.php">Sign out</a></li>
                        <?php else: ?>
                            <li><a href="<?= $viewsPath ?>login.php">Login</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p class="footer-copy">
                &copy; 2026 CMS. Copyright by <strong>Ou Sreylin</strong>.
            </p>
        </div>
    </div>
</footer>