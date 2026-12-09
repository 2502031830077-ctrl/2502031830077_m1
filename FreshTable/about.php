<?php
require_once 'config.php';
require_once 'includes/functions.php';

$page_title = 'About';

require 'includes/header.php';
?>

<main class="page page-narrow">
    <p class="eyebrow">// about.php</p>
    <h1>About FreshTable</h1>

    <div class="about-grid">
        <div>
            <h2>Our Story</h2>
            <p>FreshTable began with a simple vision: to bring authentic restaurant-quality meals to every table, delivered with speed and care through our digital ordering system.</p>
            <p>Founded in 2024, our platform connects diners directly with skilled kitchen staff, ensuring every dish is prepared fresh and arrives exactly as intended.</p>

            <h3>Fresh Ingredients</h3>
            <p>We source the finest ingredients from local suppliers, ensuring every bite delivers genuine flavor and nutritional value.</p>

            <h3>Hourly Fresh</h3>
            <p>Our kitchen begins fresh each morning, preparing meals with traditional techniques passed down through generations.</p>

            <h3>Your Table Awaits</h3>
            <p>Whether you're dining in or ordering for delivery, FreshTable brings the restaurant experience directly to you.</p>
        </div>

        <div class="about-image">
            <img src="assets/images/about.jpg" alt="FreshTable kitchen" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iODAwIiBoZWlnaHQ9IjYwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjRmlsbERhcmtlciIvPjx0ZXh0IHg9IjUwJSIgeT0iNTQiIGZvbnQtZmFtaWx5PSJNYW51YWxzIiBmb250LXNpemU9IjE0IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSIjNmE3MDYwIj5LYW1pbmdJbmZvcm1hdGlvbjwvdGV4dD48L3N2Zz4=">
        </div>
    </div>

    <div class="about-grid" style="margin-top: 3rem;">
        <div class="about-image">
            <img src="assets/images/team.jpg" alt="FreshTable team" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iODAwIiBoZWlnaHQ9IjYwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjRmlsbERhcmtlciIvPjx0ZXh0IHg9IjUwJSIgeT0iNTQiIGZvbnQtZmFtaWx5PSJNYW51YWxzIiBmb250LXNpemU9IjE0IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSIjNmE3MDYwIj5UZW1wbGF0ZTwvdGV4dD48L3N2Zz4=">
        </div>
        <div>
            <h2>Our Values</h2>

            <h3>Quality First</h3>
            <p>We never compromise on the quality of our ingredients. Every dish is crafted with care, using only the freshest components available.</p>

            <h3>Speed & Service</h3>
            <p>Our streamlined ordering system means your food arrives faster, with real-time updates on preparation status.</p>

            <h3>Community Focus</h3>
            <p>We work directly with local farmers, artisans, and suppliers to support our community while delivering exceptional flavors.</p>

            <h3>Transparency</h3>
            <p>Track every ingredient, know every preparation, and trust every delivery with our open kitchen philosophy.</p>
        </div>
    </div>

    <div class="about-grid" style="margin-top: 3rem;">
        <div>
            <h2>Menu Categories</h2>
            <ul>
                <li><strong>Starters</strong> - Appetizing first bites to awaken your palate</li>
                <li><strong>Main Course</strong> - Hearty, satisfying meals as the centerpiece</li>
                <li><strong>Beverages</strong> - Fresh teas, coffees, and refreshing drinks</li>
                <li><strong>Desserts</strong> - Sweet endings to complete your dining experience</li>
            </ul>
        </div>

        <div class="about-image">
            <img src="assets/images/menu.jpg" alt="FreshTable menu" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iODAwIiBoZWlnaHQ9IjYwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjRmlsbERhcmtlciIvPixo textIGg9IjUwJSIgeT0iNTQiIGZvbnQtZmFtaWx5PSJNYW51YWxzIiBmb250LXNpemU9IjE0IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSIjNmE3MDYwIj5NZW51PC90ZXh0Pjwvc3ZnPg==">
        </div>
    </div>
</main>

<?php require 'includes/footer.php'; ?>
<style>
.about-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
}

.about-grid h2 { margin-bottom: 1rem; }

.about-grid ul {
    list-style: none;
    padding: 0;
}

.about-grid ul li {
    padding: 0.5rem 0;
    border-bottom: 1px solid var(--border);
}

.about-image img {
    width: 100%;
    border-radius: 12px;
    object-fit: cover;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

@media (max-width: 768px) {
    .about-grid { grid-template-columns: 1fr; }
}
</style>