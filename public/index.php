<?php
require_once "../src/database.php";
require_once "../src/auth.php";
require_login();

$store_filter = isset($_GET['store']) ? (int) $_GET['store'] : 0;

$stores_query = $conn->query("SELECT store_id, store_name FROM STORE ORDER BY store_name");
$all_stores = $stores_query->fetch_all(MYSQLI_ASSOC);

$store_where = $store_filter ? "AND v.store_id = $store_filter" : "";

$result = $conn->query("
    SELECT v.vehicle_id, v.brand, v.model, v.vehicle_year, v.price, v.body_style,
           v.fuel_type, v.exterior_color, v.interior_color, v.mileage, v.seating_capacity,
           v.drivetrain, v.transmission, v.is_available, s.store_name,
           fv.mpg, ev.vehicle_range,
           GROUP_CONCAT(DISTINCT vc.condition_type ORDER BY vc.condition_type SEPARATOR ', ') AS conditions,
           GROUP_CONCAT(DISTINCT vf.feature_name ORDER BY vf.feature_name SEPARATOR ', ') AS features
    FROM VEHICLE v
    JOIN STORE s ON v.store_id = s.store_id
    LEFT JOIN FUEL_VEHICLE fv ON v.vehicle_id = fv.vehicle_id
    LEFT JOIN ELECTRIC_VEHICLE ev ON v.vehicle_id = ev.vehicle_id
    LEFT JOIN VEHICLE_CONDITION vc ON v.vehicle_id = vc.vehicle_id
    LEFT JOIN VEHICLE_FEATURE vf ON v.vehicle_id = vf.vehicle_id
    WHERE v.is_available = true $store_where
    GROUP BY v.vehicle_id, s.store_name, fv.mpg, ev.vehicle_range
    ORDER BY v.price ASC
");
$vehicles = $result->fetch_all(MYSQLI_ASSOC);

$reviews_result = $conn->query("
    SELECT r.rating, r.review_text, r.created_at,
           u.first_name, u.last_name,
           v.brand, v.model, v.vehicle_year
    FROM REVIEW r
    JOIN USER u ON r.user_id = u.user_id
    JOIN VEHICLE v ON r.vehicle_id = v.vehicle_id
    ORDER BY r.created_at DESC
");
$reviews = $reviews_result->fetch_all(MYSQLI_ASSOC);

$styles = ['style1', 'style2', 'style3', 'style4', 'style5', 'style6'];
$colorMap = [
    'white' => 'white.png',
    'black' => 'black.png',
    'silver' => 'silver.png',
    'gray' => 'gray.png',
    'blue' => 'blue.png',
    'red' => 'red.png',
    'green' => 'green.png',
    'yellow' => 'yellow.png',
    'beige' => 'beige.png',
];
?>
<!DOCTYPE HTML>
<html>

<head>
    <title>Clutch &amp; Drive</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <link rel="stylesheet" href="assets/css/main.css" />
    <link rel="stylesheet" href="assets/css/index.css" />
    <noscript>
        <link rel="stylesheet" href="assets/css/noscript.css" />
    </noscript>
    <style>

    </style>
</head>

<body class="is-preload">

    <nav class="site-nav">
        <a href="index.php" class="brand">Clutch &amp; Drive</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="search.php">Search</a>
            <?php if (is_admin()): ?>
                <a href="all_tables.php">All Tables</a>
                <a href="admin_vehicles.php">Admin Panel</a>
            <?php endif; ?>
            <?php if (is_logged_in()): ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>

    <div id="wrapper">
        <div id="main">
            <div class="inner">
                <header>
                    <h1>Available Vehicles</h1>
                    <p>Browse our current inventory. Click any vehicle to see full details.</p>
                </header>

                <div class="store-filter-bar">
                    <form method="get" id="store-form">
                        <label for="store-select">Filter by Store</label>
                        <select name="store" id="store-select"
                            onchange="document.getElementById('store-form').submit()">
                            <option value="">All Stores</option>
                            <?php foreach ($all_stores as $s): ?>
                                <option value="<?= $s['store_id'] ?>" <?= $store_filter == $s['store_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($s['store_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </div>

                <section class="tiles">
                    <?php foreach ($vehicles as $i => $v):
                        $style = $styles[$i % count($styles)];
                        $colorKey = strtolower($v['exterior_color']);
                        $img = 'images/' . ($colorMap[$colorKey] ?? 'silver.png');
                        $modalId = 'modal-' . $v['vehicle_id'];
                        ?>
                        <article class="<?= $style ?>">
                            <span class="image">
                                <img src="<?= htmlspecialchars($img) ?>"
                                    alt="<?= htmlspecialchars($v['exterior_color']) ?>" />
                            </span>
                            <a href="#" class="open-modal" data-modal="<?= $modalId ?>">
                                <h2><?= htmlspecialchars($v['brand'] . ' ' . $v['model']) ?></h2>
                                <div class="content">
                                    <p>
                                        <?= htmlspecialchars($v['exterior_color']) ?> &bull;
                                        <?= htmlspecialchars(ucfirst($v['body_style'])) ?> &bull;
                                        <?= $v['is_available'] ? 'Available' : 'Sold' ?>
                                    </p>
                                </div>
                            </a>
                        </article>
                    <?php endforeach; ?>
                    <?php if (empty($vehicles)): ?>
                        <p style="color:var(--c4);padding:1em 0;">No vehicles found for this store.</p>
                    <?php endif; ?>
                </section>
            </div>
        </div>
    </div>

    <?php if (!empty($reviews)): ?>
        <section class="reviews-section">
            <div class="reviews-inner">
                <h2>Customer Reviews</h2>
                <p class="reviews-subtitle">What our buyers are saying</p>
                <div class="reviews-grid">
                    <?php foreach ($reviews as $r):
                        $stars = str_repeat('★', (int) $r['rating']) . str_repeat('☆', 5 - (int) $r['rating']);
                        $date = date('M j, Y', strtotime($r['created_at']));
                        ?>
                        <div class="review-card">
                            <div class="review-stars"><?= $stars ?></div>
                            <?php if ($r['review_text']): ?>
                                <p class="review-text">&ldquo;<?= htmlspecialchars($r['review_text']) ?>&rdquo;</p>
                            <?php endif; ?>
                            <div class="review-meta">
                                <strong><?= htmlspecialchars($r['first_name'] . ' ' . $r['last_name']) ?></strong><br>
                                <?= htmlspecialchars($r['vehicle_year'] . ' ' . $r['brand'] . ' ' . $r['model']) ?> &bull;
                                <?= $date ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php foreach ($vehicles as $v):
        $modalId = 'modal-' . $v['vehicle_id'];
        $efficiency = $v['mpg'] ? $v['mpg'] . ' MPG' : ($v['vehicle_range'] ? $v['vehicle_range'] . ' mi range' : null);
        ?>
        <div class="modal-overlay" id="<?= $modalId ?>">
            <div class="modal-box">
                <button class="close-btn close-modal">&times;</button>
                <h2><?= htmlspecialchars($v['vehicle_year'] . ' ' . $v['brand'] . ' ' . $v['model']) ?></h2>
                <div class="modal-price">$<?= number_format($v['price'], 2) ?></div>
                <span class="avail-badge <?= $v['is_available'] ? 'avail-yes' : 'avail-no' ?>">
                    <?= $v['is_available'] ? 'Available' : 'Sold' ?>
                </span>
                <dl class="modal-detail-grid">
                    <dt>Body Style</dt>
                    <dd><?= htmlspecialchars(ucfirst($v['body_style'])) ?></dd>
                    <dt>Fuel Type</dt>
                    <dd><?= htmlspecialchars(strtoupper($v['fuel_type'])) ?></dd>
                    <dt>Drivetrain</dt>
                    <dd><?= htmlspecialchars($v['drivetrain']) ?></dd>
                    <dt>Transmission</dt>
                    <dd><?= htmlspecialchars(ucfirst($v['transmission'])) ?></dd>
                    <dt>Mileage</dt>
                    <dd><?= number_format($v['mileage']) ?> mi</dd>
                    <dt>Seating</dt>
                    <dd><?= (int) $v['seating_capacity'] ?></dd>
                    <dt>Exterior</dt>
                    <dd><?= htmlspecialchars($v['exterior_color']) ?></dd>
                    <dt>Interior</dt>
                    <dd><?= htmlspecialchars($v['interior_color']) ?></dd>
                    <?php if ($efficiency): ?>
                        <dt>Efficiency</dt>
                        <dd><?= htmlspecialchars($efficiency) ?></dd>
                    <?php endif; ?>
                    <dt>Store</dt>
                    <dd><?= htmlspecialchars($v['store_name']) ?></dd>
                </dl>
                <?php if ($v['conditions']): ?>
                    <p class="modal-section-label">Condition</p>
                    <div class="modal-tags">
                        <?php foreach (explode(', ', $v['conditions']) as $c): ?>
                            <span class="modal-tag"><?= htmlspecialchars(ucfirst($c)) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <?php if ($v['features']): ?>
                    <p class="modal-section-label">Features</p>
                    <div class="modal-tags">
                        <?php foreach (explode(', ', $v['features']) as $f): ?>
                            <span class="modal-tag"><?= htmlspecialchars(ucfirst($f)) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>

    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/browser.min.js"></script>
    <script src="assets/js/breakpoints.min.js"></script>
    <script src="assets/js/util.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        $(document).on('click', '.open-modal', function (e) {
            e.preventDefault();
            $('#' + $(this).data('modal')).addClass('active');
        });
        $(document).on('click', '.close-modal', function () {
            $(this).closest('.modal-overlay').removeClass('active');
        });
        $(document).on('click', '.modal-overlay', function (e) {
            if ($(e.target).hasClass('modal-overlay')) $(this).removeClass('active');
        });
        $(document).on('keydown', function (e) {
            if (e.key === 'Escape') $('.modal-overlay.active').removeClass('active');
        });
    </script>
</body>

</html>