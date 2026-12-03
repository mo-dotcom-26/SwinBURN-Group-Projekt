<?php
if (
    $_SERVER['REQUEST_METHOD'] !== 'POST'
    || !isset($_POST['jobref'], $_POST['firstname'], $_POST['lastname'])
) {
    header('Location: apply.php');
    exit;
}

$pageTitle = 'Application | SwinBURN';
$currentPage = 'apply';
include 'code_modules/header.php';
?>
<main id="main">
    <h1>Job application</h1>
    <p>Your application has not been saved.</p>
    <p><a href="apply.php">Return to the application form</a></p>
</main>
<?php include 'code_modules/footer.php'; ?>
