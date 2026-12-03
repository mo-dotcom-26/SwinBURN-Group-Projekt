<?php
// ==========================================================================
// Author: Moritz - 106694564
// Stylesheet author: Tuan - 106908210
//
// Page structure:
// 1. Hero text  - Company name and integrated image
// 2. main       - Information about our company and featured products
// 3. footer     - Jira link, GitHub link and email link (via includes/footer.php)
// ==========================================================================

$pageTitle = 'Home | SwinBURN - Study Equipment & Tools';
$currentPage = 'index';

require_once __DIR__ . '/includes/header.php';
?>

    <main>
        <br>
        <br>
        <br>
        <!-- Company Name -->
        <h1 id="heroText">SW <img src="images/burn.png" alt="flameSubtitleBURN" class="heading-image"> IN</h1>

        <!-- Slogan -->
        <h1 id="slogan">Start burning up that pile of "todo" with SwinBURN!</h1>

        <br>
        <!-- Description -->
        <div class="description">
            <h1>What do we provide?</h1>
            <p>
                At SwinBURN we seek to aid you throughout your university journey, supplying you with all the equipment, 
                tools and guides you will ever need! We have everything from sleek notebooks to the highest end study
                earbuds so you will never have to worry about chit chatter in the library.
            </p>
        </div>
        <br><br><br><br><br><br><br>
        <!-- Featured Example Products Table-->
        <h1>Featured Product Bundles:</h1>
        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Bundle Name</th>
                    <th>Items Included</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td rowspan="2" class="table-category">Study Essentials</td>
                    <td>Starter Pack</td>
                    <td>Sleek Notebook, Pen Set</td>
                    <td>$15.00</td>
                </tr>
                <tr>
                    <td>Focus Kit</td>
                    <td>Study Earbuds, Notebook</td>
                    <td>$45.00</td>
                </tr>
                <tr>
                    <td class="table-category">Tech Gear</td>
                    <td>Library Pro Bundle</td>
                    <td>Noise-Cancelling Earbuds, Portable Charger</td>
                    <td>$85.00</td>
                </tr>
                <tr>
                    <td rowspan="3" class="table-category">Creative Workflow</td>
                    <td>Beginner Artist</td>
                    <td>100pg Sketch Book, Customizable Pencil Set</td>
                    <td>$20.00</td>
                </tr>
                <tr>
                    <td>Aspiring Painter</td>
                    <td>Easle, Quality Oil Paints, 3 Brush Combo</td>
                    <td>$89.00</td>
                </tr>
                <tr>
                    <td>Crafty kit</td>
                    <td>Hot Glue Gun (glue included), Modeling Figurine, Box Cutter + Attachements</td>
                    <td>$55.00</td>
                </tr>
            </tbody>
        </table>
        <br><br>
        <!-- Search Box -->
        <form action="search.php" method="GET" target="_blank">
            <h1>Search Our Catalog:</h1>
            <label for="search-input">Find Equipment &amp; Tools...</label>
            <input type="search" id="search-input" name="q" placeholder="Search notebooks, earbuds..." required>
            <button type="submit">Search</button>
        </form>
        <br><br><br><br><br>
    </main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
