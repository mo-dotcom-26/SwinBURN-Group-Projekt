<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

/*
  manage.php - HR manager page (protected)
  ...
*/

if (empty($_SESSION['manager'])) {
    header('Location: login.php');
    exit;
}
/*
  manage.php - HR manager page (protected)
  Lists / filters / sorts EOIs, deletes by job reference, changes status.
  Assumes: settings.php defines $host, $user, $password, $database
           login.php sets $_SESSION['manager'] after a successful login
*/


// ---- Access control: only a logged-in manager gets in ----
if (empty($_SESSION['manager'])) {
    header('Location: login.php');
    exit;
}

// CSRF token for the POST forms (delete / update status)
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

require_once 'settings.php';
$conn = @mysqli_connect($host, $user, $password, $database);
if (!$conn) {
    http_response_code(500);
    exit('Database connection failed.');
}
mysqli_set_charset($conn, 'utf8mb4');

// Whitelists (never put raw user input into ORDER BY)
$statuses   = ['New', 'Current', 'Final'];
$sortFields = [
    'EOInumber'     => 'EOI number',
    'job_reference' => 'Job reference',
    'first_name'    => 'First name',
    'last_name'     => 'Last name',
    'status'        => 'Status',
    'submitted_at'  => 'Date submitted',
];

function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

$message = '';
$error   = '';

// ---- Handle actions (POST only) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'delete_job') {
            $ref = trim($_POST['job_reference'] ?? '');
            if (!preg_match('/^[A-Za-z0-9]{5}$/', $ref)) {
                $error = 'Please choose a valid job reference.';
            } else {
                $stmt = mysqli_prepare($conn, 'DELETE FROM eoi WHERE job_reference = ?');
                mysqli_stmt_bind_param($stmt, 's', $ref);
                mysqli_stmt_execute($stmt);
                $n = mysqli_stmt_affected_rows($stmt);
                mysqli_stmt_close($stmt);
                $message = "Deleted $n EOI(s) for job reference $ref.";
            }
        } elseif ($action === 'update_status') {
            $id     = filter_var($_POST['eoi_number'] ?? '', FILTER_VALIDATE_INT);
            $status = $_POST['status'] ?? '';
            if ($id === false || !in_array($status, $statuses, true)) {
                $error = 'Invalid status update.';
            } else {
                $stmt = mysqli_prepare($conn, 'UPDATE eoi SET status = ? WHERE EOInumber = ?');
                mysqli_stmt_bind_param($stmt, 'si', $status, $id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
                $message = "EOI #$id status changed to $status.";
            }
        }
    }
}

// ---- Filters and sorting (GET) ----
$fJob   = trim($_GET['job_reference'] ?? '');
$fFirst = trim($_GET['first_name'] ?? '');
$fLast  = trim($_GET['last_name'] ?? '');
$sort   = $_GET['sort'] ?? 'EOInumber';
if (!array_key_exists($sort, $sortFields)) {
    $sort = 'EOInumber';
}
$dir = (($_GET['dir'] ?? 'asc') === 'desc') ? 'DESC' : 'ASC';

$where  = [];
$types  = '';
$params = [];
if ($fJob !== '') {
    $where[]  = 'job_reference = ?';
    $types   .= 's';
    $params[] = $fJob;
}
if ($fFirst !== '') {
    $where[]  = 'first_name LIKE ?';
    $types   .= 's';
    $params[] = '%' . addcslashes($fFirst, '%_\\') . '%';
}
if ($fLast !== '') {
    $where[]  = 'last_name LIKE ?';
    $types   .= 's';
    $params[] = '%' . addcslashes($fLast, '%_\\') . '%';
}

$sql = 'SELECT EOInumber, job_reference, first_name, last_name, email, phone,
               skills, status, submitted_at FROM eoi'
     . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
     . " ORDER BY $sort $dir";   // $sort/$dir come from the whitelists above

$stmt = mysqli_prepare($conn, $sql);
if ($params) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Job references that exist (for the dropdowns)
$jobRefs = [];
$refRes = mysqli_query($conn, 'SELECT DISTINCT job_reference FROM eoi ORDER BY job_reference');
while ($r = mysqli_fetch_assoc($refRes)) {
    $jobRefs[] = $r['job_reference'];
}
$pageTitle   = 'Manage EOIs - SwinBURN';
$currentPage = 'manage';
include 'header.inc';
?>
<main>
  <h1>HR Manager - Expressions of Interest</h1>
  <p><a href="logout.php">Log out</a></p>

  <?php if ($message): ?><p class="form-success" role="status"><?= e($message) ?></p><?php endif; ?>
  <?php if ($error): ?><p class="form-error" role="alert"><?= e($error) ?></p><?php endif; ?>

  <!-- Filter + sort -->
  <form novalidate method="get" action="manage.php">
    <fieldset>
      <legend>Search and sort</legend>
      <div class="form-row">
        <label for="job_reference">Job reference</label>
        <select id="job_reference" name="job_reference">
          <option value="">All jobs</option>
          <?php foreach ($jobRefs as $ref): ?>
            <option value="<?= e($ref) ?>" <?= $fJob === $ref ? 'selected' : '' ?>><?= e($ref) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-row">
        <label for="first_name">First name (optional)</label>
        <input type="text" id="first_name" name="first_name" value="<?= e($fFirst) ?>">
      </div>
      <div class="form-row">
        <label for="last_name">Last name (optional)</label>
        <input type="text" id="last_name" name="last_name" value="<?= e($fLast) ?>">
      </div>
      <div class="form-row">
        <label for="sort">Sort by</label>
        <select id="sort" name="sort">
          <?php foreach ($sortFields as $field => $label): ?>
            <option value="<?= e($field) ?>" <?= $sort === $field ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-row">
        <label for="dir">Order</label>
        <select id="dir" name="dir">
          <option value="asc"  <?= $dir === 'ASC'  ? 'selected' : '' ?>>Ascending</option>
          <option value="desc" <?= $dir === 'DESC' ? 'selected' : '' ?>>Descending</option>
        </select>
      </div>
      <div class="form-buttons">
        <button type="submit">Show EOIs</button>
        <a class="btn" href="manage.php">List all</a>
      </div>
    </fieldset>
  </form>

  <!-- Delete by job reference -->
  <form novalidate method="post" action="manage.php"
        onsubmit="return confirm('Delete ALL EOIs for this job reference? This cannot be undone.');">
    <fieldset>
      <legend>Delete EOIs by job reference</legend>
      <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
      <input type="hidden" name="action" value="delete_job">
      <div class="form-row">
        <label for="del_ref">Job reference</label>
        <select id="del_ref" name="job_reference">
          <option value="">Choose...</option>
          <?php foreach ($jobRefs as $ref): ?>
            <option value="<?= e($ref) ?>"><?= e($ref) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn-danger">Delete all for this job</button>
    </fieldset>
  </form>

  <!-- Results -->
  <h2>Results</h2>
  <?php if (mysqli_num_rows($result) === 0): ?>
    <p class="empty-state">No EOIs found.</p>
  <?php else: ?>
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>EOI #</th><th>Job ref</th><th>Name</th><th>Email</th>
            <th>Phone</th><th>Skills</th><th>Submitted</th><th>Status</th>
          </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= e($row['EOInumber']) ?></td>
            <td><?= e($row['job_reference']) ?></td>
            <td><?= e($row['first_name'] . ' ' . $row['last_name']) ?></td>
            <td><?= e($row['email']) ?></td>
            <td><?= e($row['phone']) ?></td>
            <td><?= e(str_replace(',', ', ', $row['skills'])) ?></td>
            <td><?= e($row['submitted_at']) ?></td>
            <td>
              <form novalidate method="post" action="manage.php?<?= e($_SERVER['QUERY_STRING']) ?>">
                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="eoi_number" value="<?= e($row['EOInumber']) ?>">
                <label for="status-<?= e($row['EOInumber']) ?>" class="visually-hidden">Status for EOI <?= e($row['EOInumber']) ?></label>
                <select id="status-<?= e($row['EOInumber']) ?>" name="status">
                  <?php foreach ($statuses as $s): ?>
                    <option value="<?= e($s) ?>" <?= $row['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" class="btn-small">Update</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</main>
<?php
include 'footer.inc';
mysqli_stmt_close($stmt);
mysqli_close($conn);
