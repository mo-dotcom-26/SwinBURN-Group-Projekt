<?php
/*Coder's name: Nguyen Nguyen Thuy Tram
This is to render job descriptions and every details DYNAMICALLY with PHP from jobs.php page.
*/
require_once 'settings.php';

// 1. Get the data
//below is turn on/off a setting since PHP 8.1 set raise exception as default so report_off acts as a constant -> turn off exception
mysqli_report(MYSQLI_REPORT_OFF);
// all are required for a mysqli_login, conn hold the line.
$conn = mysqli_connect($host, $user, $password, $database);
//keep the job list empty if the database is unavailable.
$jobs = [];
//read the search term from the URL and trim surrounding whitespace 
if (isset($_GET['q']) && is_string($_GET['q'])) {
    $search = trim($_GET['q']);
} else {
    $search = '';
}
//if mysqli does not raise exception, conn will be false. but once connected, use UTF-8.
if ($conn) {
    mysqli_set_charset($conn, 'utf8mb4');
    // '?' acts as a space holder to keep search input separate from SQL. 
    $sql = 'SELECT * FROM jobs
            WHERE title LIKE ? OR job_reference LIKE ? OR about_role LIKE ?
            ORDER BY title';
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        // escape LIKE wildcards in the input and match substrings.
        $like = '%' . addcslashes($search, '%_\\') . '%';
        // if user input any string that is not whole, not matched to the data fiels, % will concatenate 2 sides. for example, "secur" so "security engineer" will be as rendered as result after sending the form.
        mysqli_stmt_bind_param($stmt, 'sss', $like, $like, $like);
        // above is 3 like for 1 keywword. 1st like: fill in the title LIKE? 2nd  LIEK fillss in the job reference, 3rrd LIKE fills in about_role
        mysqli_stmt_execute($stmt);
        // run the function. for example, MKT will run job_reference after database looking for the frame from addcslashes and data extraction from mysqli_stmt_bind_param. 
        $jobs = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
        // fetch all data result from the mysqli_stmt_execute into arrays.
        mysqli_stmt_close($stmt);
    }
    mysqli_close($conn);
}

// 2. Helpers
function e($text)
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function print_list($heading, $text)
{
    echo '<h4 class="job-label">' . e($heading) . ':</h4><ul>';
    foreach (explode("\n", $text) as $item) {
        if (trim($item) !== '') {
            echo '<li>' . e(trim($item)) . '</li>';
        }
    }
    echo '</ul>';
}

// 3. Print the page
$pageTitle = 'Jobs | SwinBURN';
$currentPage = 'jobs';
// shared header (navigation and stylesheet)
include __DIR__ . '/header.inc';
?>
<main id="main">
    <h1>Jobs at SwinBURN</h1>
    <p>Join the team behind study gear, product listings, online workflows.</p>
    <div class="page">
        <section>
            <h2>Open roles:</h2>
            <!--disable all HTML form validation at the client side. -->
            <form action="jobs.php" method="get" novalidate>
                <label for="q">Search jobs</label>
                <input type="search" id="q" name="q" value="<?= e($search) ?>">
                <button type="submit">Search</button>
                <a href="jobs.php">Show all</a>
            </form>
            <?php if (!$jobs): ?>
                <p>No matching jobs found.</p>
            <?php endif; ?>

            <?php foreach ($jobs as $job): ?>
                <article class="job-card">
                    <h3><?= e($job['title']) ?></h3>
                    <p class="job-ref"><strong>Reference number:</strong> <?= e($job['job_reference']) ?></p>

                    <?php if (!empty($job['quote_text'])): ?>
                        <aside>
                            <blockquote>
                                <p>"<?= e($job['quote_text']) ?>"</p>
                                <footer>&mdash; <?= e($job['quote_author']) ?></footer>
                            </blockquote>
                        </aside>
                    <?php endif; ?>

                    <h4 class="job-label">About the role:</h4>
                    <p><?= e($job['about_role']) ?></p>
                    <?php
                    print_list('What you will do', $job['duties']);
                    print_list('What success looks like', $job['success']);
                    print_list('What we are looking for', $job['requirements']);
                    print_list($job['benefits_title'], $job['benefits']);
                    ?>
                    <p>Posted: <?= e(date('j F Y', strtotime($job['posted_date']))) ?>.
                        Closing: <?= e(date('j F Y', strtotime($job['closing_date']))) ?>.</p>
                </article>
            <?php endforeach; ?>
        </section>
    </div>
    <!--do all the validations on the server side-->
    <section class="job-form-section">
        <h2>Found your job? Click the link below to start your application!</h2>
        <p><a class="apply-link" href="apply.php">Apply now</a></p>
    </section>
    <section>
        <h2>How to apply</h2>
        <ol>
            <li>Fill in the form on the <a href="apply.php">Apply page</a></li>
            <li>Enter the job reference number of the role</li>
        </ol>
        <p>Questions: <a href="mailto:SwinBURNAssistance@gmail.com">SwinBURNAssistance@gmail.com</a>.</p>
    </section>
</main>
<?php include __DIR__ . '/footer.inc'; ?>
