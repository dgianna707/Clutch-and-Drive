<?php
require_once "../src/database.php";
require_once "../src/auth.php";
require_login();

$store_filter = isset($_GET['store']) ? (int)$_GET['store'] : 0;

$stores_query = $conn->query("SELECT store_id, store_name FROM STORE ORDER BY store_name");
$all_stores   = $stores_query->fetch_all(MYSQLI_ASSOC);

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

$styles   = ['style1','style2','style3','style4','style5','style6'];
$colorMap = [
    'white'  => 'white.png',  'black'  => 'black.png',
    'silver' => 'silver.png', 'gray'   => 'gray.png',
    'blue'   => 'blue.png',   'red'    => 'red.png',
    'green'  => 'green.png',  'yellow' => 'yellow.png',
    'beige'  => 'beige.png',
];
?>
<!DOCTYPE HTML>
<html>
<head>
    <title>Clutch &amp; Drive</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <link rel="stylesheet" href="assets/css/main.css" />
    <noscript><link rel="stylesheet" href="assets/css/noscript.css" /></noscript>
    <style>
        :root { --c1:#D0DDD7; --c2:#A5AE9E; --c3:#7E846B; --c4:#594E36; --c5:#2F2504; }

        body { background: url("images/abstract-luxury-light-cream-beige-brown-like-cotton-silk-texture-pattern-background.jpg") center/cover fixed; color: var(--c5); min-height: 100vh; }
        #wrapper { background: transparent; }

        .site-nav {
            position: sticky; top: 0; z-index: 10000;
            background: var(--c4);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0.85rem 2.5rem;
            border-bottom: 2px solid var(--c3);
        }
        .site-nav .brand {
            font-size: 1.55rem; font-weight: 900; color: var(--c1);
            text-decoration: none; letter-spacing: 0.04em; text-transform: uppercase; white-space: nowrap;
        }
        .site-nav .brand:hover { color: var(--c2); }
        .site-nav .nav-links { display: flex; align-items: center; gap: 1.75rem; }
        .site-nav .nav-links a {
            color: var(--c2); text-decoration: none; font-size: 0.82rem;
            letter-spacing: 0.08em; text-transform: uppercase; transition: color 0.2s;
        }
        .site-nav .nav-links a:hover { color: var(--c1); }

        #main .inner > header { padding-top: 3em; padding-bottom: 1em; }
        #main .inner > header h1 { color: var(--c5); }
        #main .inner > header p  { color: var(--c4); }

        .store-filter-bar { margin-bottom: 1.75em; }
        .store-filter-bar label {
            color: var(--c4); font-size: 0.75rem;
            letter-spacing: 0.08em; text-transform: uppercase; margin-right: 0.6rem;
        }
        .store-filter-bar select {
            background: #fff; border: 1px solid var(--c2); border-radius: 4px;
            padding: 0.5rem 1rem 0.5rem 0.85rem; color: var(--c5);
            font-family: inherit; font-size: 0.88rem; outline: none;
            cursor: pointer; transition: border-color 0.2s;
        }
        .store-filter-bar select:focus { border-color: var(--c4); }

        .tiles article.style1 > .image:before,
        .tiles article.style2 > .image:before,
        .tiles article.style3 > .image:before,
        .tiles article.style4 > .image:before,
        .tiles article.style5 > .image:before,
        .tiles article.style6 > .image:before { background-color: var(--c4) !important; opacity: 0.5 !important; transition: opacity 0.3s ease !important; }
        .tiles article > .image:after { opacity: 0 !important; }
        body:not(.is-touch) .tiles article:hover > .image:before {
            background-color: transparent !important; opacity: 0 !important;
        }
        .tiles article > a h2 { color: #fff; text-shadow: 0 1px 6px rgba(0,0,0,0.8), 0 0 24px rgba(0,0,0,0.4); }
        .tiles article > a .content p { color: var(--c1); }
        body:not(.is-touch) .tiles article:hover > a h2 { text-shadow: 0 4px 16px rgba(0,0,0,1), 0 2px 40px rgba(0,0,0,0.95), 0 0 60px rgba(0,0,0,0.85), 0 1px 3px rgba(0,0,0,1); }
        body:not(.is-touch) .tiles article:hover > a .content p { text-shadow: 0 3px 12px rgba(0,0,0,1), 0 1px 30px rgba(0,0,0,0.95), 0 0 50px rgba(0,0,0,0.8); color: #fff; }

        .reviews-section { background: var(--c5); padding: 4em 0; }
        .reviews-inner { max-width: 1200px; margin: 0 auto; padding: 0 2.5rem; }
        .reviews-inner h2 { color: var(--c1); font-size: 1.6rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; margin-bottom: 0.4em; }
        .reviews-inner .reviews-subtitle { color: var(--c3); font-size: 0.9rem; margin-bottom: 2em; }
        .reviews-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; }
        .review-card { background: var(--c4); border: 1px solid var(--c3); border-radius: 6px; padding: 1.5rem; display: flex; flex-direction: column; gap: 0.75rem; }
        .review-stars { color: #c9a84c; font-size: 1.1rem; letter-spacing: 0.1em; }
        .review-text { color: var(--c1); font-style: italic; font-size: 0.9rem; line-height: 1.6; flex: 1; }
        .review-meta { color: var(--c2); font-size: 0.8rem; border-top: 1px solid var(--c3); padding-top: 0.6rem; }
        .review-meta strong { color: var(--c1); }

        .modal-overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.75); z-index: 99999; overflow-y: auto;
        }
        .modal-overlay.active { display: flex; align-items: center; justify-content: center; }
        .modal-box {
            background: var(--c5); color: var(--c2); border: 1px solid var(--c4);
            border-radius: 6px; padding: 2rem 2.5rem; max-width: 600px;
            width: 90%; position: relative; margin: 2rem auto;
        }
        .modal-box h2 { color: var(--c1); margin-bottom: 0.5rem; font-size: 1.25rem; }
        .modal-box .close-btn { position: absolute; top: 1rem; right: 1.25rem; background: none; border: none; color: var(--c3); font-size: 1.5rem; cursor: pointer; line-height: 1; }
        .modal-box .close-btn:hover { color: var(--c1); }
        .modal-price { font-size: 1.4rem; color: var(--c1); font-weight: bold; margin: 0.4rem 0; }
        .modal-detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.4rem 1.5rem; font-size: 0.9rem; margin: 1rem 0; }
        .modal-detail-grid dt { color: var(--c3); }
        .modal-detail-grid dd { color: var(--c1); margin: 0; }
        .modal-tags { display: flex; flex-wrap: wrap; gap: 0.4rem; margin-top: 0.3rem; }
        .modal-tag { background: var(--c4); border: 1px solid var(--c3); border-radius: 3px; padding: 0.2rem 0.6rem; font-size: 0.8rem; color: var(--c2); }
        .modal-section-label { color: var(--c3); font-size: 0.85rem; margin: 0.75rem 0 0.3rem; }
        .avail-badge { display: inline-block; padding: 0.15rem 0.6rem; border-radius: 3px; font-size: 0.8rem; font-weight: bold; }
        .avail-yes { background: #1a3a1a; color: #7dca7d; }
        .avail-no  { background: #3a1a1a; color: #ca7d7d; }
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
                    <select name="store" id="store-select" onchange="document.getElementById('store-form').submit()">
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
                    $style    = $styles[$i % count($styles)];
                    $colorKey = strtolower($v['exterior_color']);
                    $img      = 'images/' . ($colorMap[$colorKey] ?? 'silver.png');
                    $modalId  = 'modal-' . $v['vehicle_id'];
                ?>
                <article class="<?= $style ?>">
                    <span class="image">
                        <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($v['exterior_color']) ?>" />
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
                $stars = str_repeat('★', (int)$r['rating']) . str_repeat('☆', 5 - (int)$r['rating']);
                $date  = date('M j, Y', strtotime($r['created_at']));
            ?>
            <div class="review-card">
                <div class="review-stars"><?= $stars ?></div>
                <?php if ($r['review_text']): ?>
                <p class="review-text">&ldquo;<?= htmlspecialchars($r['review_text']) ?>&rdquo;</p>
                <?php endif; ?>
                <div class="review-meta">
                    <strong><?= htmlspecialchars($r['first_name'] . ' ' . $r['last_name']) ?></strong><br>
                    <?= htmlspecialchars($r['vehicle_year'] . ' ' . $r['brand'] . ' ' . $r['model']) ?> &bull; <?= $date ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php foreach ($vehicles as $v):
    $modalId    = 'modal-' . $v['vehicle_id'];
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
            <dt>Body Style</dt>   <dd><?= htmlspecialchars(ucfirst($v['body_style'])) ?></dd>
            <dt>Fuel Type</dt>    <dd><?= htmlspecialchars(strtoupper($v['fuel_type'])) ?></dd>
            <dt>Drivetrain</dt>   <dd><?= htmlspecialchars($v['drivetrain']) ?></dd>
            <dt>Transmission</dt> <dd><?= htmlspecialchars(ucfirst($v['transmission'])) ?></dd>
            <dt>Mileage</dt>      <dd><?= number_format($v['mileage']) ?> mi</dd>
            <dt>Seating</dt>      <dd><?= (int)$v['seating_capacity'] ?></dd>
            <dt>Exterior</dt>     <dd><?= htmlspecialchars($v['exterior_color']) ?></dd>
            <dt>Interior</dt>     <dd><?= htmlspecialchars($v['interior_color']) ?></dd>
            <?php if ($efficiency): ?>
            <dt>Efficiency</dt>   <dd><?= htmlspecialchars($efficiency) ?></dd>
            <?php endif; ?>
            <dt>Store</dt>        <dd><?= htmlspecialchars($v['store_name']) ?></dd>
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
$(document).on('click', '.open-modal', function(e) {
    e.preventDefault();
    $('#' + $(this).data('modal')).addClass('active');
});
$(document).on('click', '.close-modal', function() {
    $(this).closest('.modal-overlay').removeClass('active');
});
$(document).on('click', '.modal-overlay', function(e) {
    if ($(e.target).hasClass('modal-overlay')) $(this).removeClass('active');
});
$(document).on('keydown', function(e) {
    if (e.key === 'Escape') $('.modal-overlay.active').removeClass('active');
});
</script>
</body>
</html>
