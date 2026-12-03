<?php
// ==========================================================================
// Author: Moritz - 106694564
// Stylesheet author: Tuan - 106908210
//
// Page structure:
// 1. Hero text  - Company name and integrated image
// 2. main       - Information about our company and rotating bundle window
// 3. footer     - Jira link, GitHub link and email link (via code_modules/footer.php)
// ==========================================================================

$pageTitle = 'Home | SwinBURN - Study Equipment & Tools';
$currentPage = 'index';

// Load database connection variables ($host, $user, $password, $database)
require_once __DIR__ . '/settings.php';

$bundles = [];
$dbError = '';

// Connect to MariaDB / MySQL using MySQLi
mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    error_log('Database connection failed: ' . $conn->connect_error);
    $dbError = 'Unable to connect to the product catalog right now.';
} else {
    $conn->set_charset('utf8mb4');

    $sql = 'SELECT bundle_id, category, bundle_name, items_included, price
            FROM featured_bundles
            ORDER BY display_order ASC, bundle_id ASC';

    $result = $conn->query($sql);

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $bundles[] = $row;
        }
        $result->free();
    } else {
        error_log('Query failed: ' . $conn->error);
        $dbError = 'Unable to load featured product bundles right now.';
    }

    $conn->close();
}

require_once __DIR__ . '/code_modules/header.php';
?>

    <main>
        <div class="hero-spacer" aria-hidden="true"></div>

        <!-- Company Name -->
        <h1 id="heroText">SW <img src="images/burn.png" alt="flameSubtitleBURN" class="heading-image"> IN</h1>

        <!-- Slogan -->
        <h1 id="slogan">Start burning up that pile of "todo" with SwinBURN!</h1>

        <div class="section-spacer-md" aria-hidden="true"></div>

        <!-- Description -->
        <div class="description">
            <h1>What do we provide?</h1>
            <p>
                At SwinBURN we seek to aid you throughout your university journey, supplying you with all the equipment,
                tools and guides you will ever need! We have everything from sleek notebooks to the highest end study
                earbuds so you will never have to worry about chit chatter in the library.
            </p>
        </div>

        <div class="section-spacer-lg" aria-hidden="true"></div>

        <!-- Featured Product Bundles Rotating Window (Loaded from MariaDB) -->
        <section class="bundle-carousel-section" aria-label="Featured Product Bundles">
            <h1>Featured Product Bundles:</h1>

            <?php if ($dbError !== ''): ?>
                <p class="bundle-status-message"><?= htmlspecialchars($dbError, ENT_QUOTES, 'UTF-8') ?></p>
            <?php elseif (empty($bundles)): ?>
                <p class="bundle-status-message">No featured product bundles available at the moment.</p>
            <?php else: ?>
                <div class="bundle-window-controls" id="bundle-carousel" data-total="<?= count($bundles) ?>">
                    <button
                        type="button"
                        class="bundle-arrow-btn"
                        id="prev-bundle-btn"
                        aria-label="Previous bundle"
                    >&lsaquo;</button>

                    <div class="bundle-window" id="bundle-window" role="region" aria-live="polite" aria-label="Bundle showcase window">
                        <?php foreach ($bundles as $index => $bundle):
                            $rawItems = explode(',', (string) $bundle['items_included']);
                            $itemsList = array_values(array_filter(array_map('trim', $rawItems), static function ($item) {
                                return $item !== '';
                            }));
                            $isActive = ($index === 0);
                        ?>
                            <article
                                class="bundle-slide"
                                data-index="<?= $index ?>"
                                <?= $isActive ? '' : 'hidden' ?>
                            >
                                <div class="bundle-window-header">
                                    <span class="bundle-category-badge">
                                        <?= htmlspecialchars($bundle['category'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                    <span class="bundle-counter">
                                        Bundle <?= $index + 1 ?> of <?= count($bundles) ?>
                                    </span>
                                </div>

                                <h2 class="bundle-title">
                                    <?= htmlspecialchars($bundle['bundle_name'], ENT_QUOTES, 'UTF-8') ?>
                                </h2>

                                <p class="bundle-items-label">Items Included (<?= count($itemsList) ?>):</p>
                                <ul class="bundle-items-list">
                                    <?php foreach ($itemsList as $item): ?>
                                        <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
                                    <?php endforeach; ?>
                                </ul>

                                <p class="bundle-price">
                                    $<?= htmlspecialchars(number_format((float) $bundle['price'], 2), ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <button
                        type="button"
                        class="bundle-arrow-btn"
                        id="next-bundle-btn"
                        aria-label="Next bundle"
                    >&rsaquo;</button>
                </div>
            <?php endif; ?>
        </section>

        <div class="section-spacer-md" aria-hidden="true"></div>

        <!-- Search Box -->
        <form action="search.php" method="GET" target="_blank">
            <h1>Search Our Catalog:</h1>
            <label for="search-input">Find Equipment &amp; Tools...</label>
            <input type="search" id="search-input" name="q" placeholder="Search notebooks, earbuds..." required>
            <button type="submit">Search</button>
        </form>

        <div class="section-spacer-xl" aria-hidden="true"></div>
    </main>

    <script>
        (function () {
            const carousel = document.getElementById('bundle-carousel');
            if (!carousel) {
                return;
            }

            const slides = Array.from(carousel.querySelectorAll('.bundle-slide'));
            const prevBtn = document.getElementById('prev-bundle-btn');
            const nextBtn = document.getElementById('next-bundle-btn');

            if (slides.length <= 1) {
                if (prevBtn) prevBtn.disabled = true;
                if (nextBtn) nextBtn.disabled = true;
                return;
            }

            let currentIndex = 0;

            function showSlide(targetIndex) {
                currentIndex = (targetIndex + slides.length) % slides.length;
                slides.forEach((slide, idx) => {
                    slide.hidden = (idx !== currentIndex);
                });
            }

            prevBtn.addEventListener('click', function () {
                showSlide(currentIndex - 1);
            });

            nextBtn.addEventListener('click', function () {
                showSlide(currentIndex + 1);
            });

            carousel.addEventListener('keydown', function (event) {
                if (event.key === 'ArrowLeft') {
                    event.preventDefault();
                    showSlide(currentIndex - 1);
                } else if (event.key === 'ArrowRight') {
                    event.preventDefault();
                    showSlide(currentIndex + 1);
                }
            });
        })();
    </script>

<?php
require_once __DIR__ . '/code_modules/footer.php';
?>
