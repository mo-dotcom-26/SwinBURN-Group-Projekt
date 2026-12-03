<?php
if (
    $_SERVER['REQUEST_METHOD'] !== 'POST'
    || !isset($_POST['jobref'], $_POST['firstname'], $_POST['lastname'])
) {
    header('Location: apply.php');
    exit;
}

$errors = [];
$data = [];
$fields = [
    'jobref', 'firstname', 'lastname', 'dob_day', 'dob_month', 'dob_year',
    'gender', 'country', 'street', 'suburb', 'state', 'postcode', 'email',
    'phone', 'otherskills'
];
foreach ($fields as $field) {
    $value = $_POST[$field] ?? '';
    if (!is_string($value) || preg_match('//u', $value) !== 1) {
        $errors[] = 'Invalid value for ' . $field . '.';
        $data[$field] = '';
    } else {
        $data[$field] = trim(stripslashes($value));
    }
}

if (!preg_match('/\A[A-Za-z0-9]{5}\z/', $data['jobref'])) {
    $errors[] = 'Job reference must contain exactly 5 letters or numbers.';
}
foreach (['firstname' => 'First name', 'lastname' => 'Last name'] as $field => $label) {
    if (!preg_match('/\A\p{L}[\p{L} ]{0,19}\z/u', $data[$field])) {
        $errors[] = $label . ' must contain letters and spaces only, up to 20 characters.';
    }
}

$dateOfBirth = '';
if (
    !preg_match('/\A[0-9]{1,2}\z/', $data['dob_day'])
    || !preg_match('/\A[0-9]{1,2}\z/', $data['dob_month'])
    || !preg_match('/\A[0-9]{4}\z/', $data['dob_year'])
) {
    $errors[] = 'Enter a valid date of birth using numeric day, month and four-digit year.';
} else {
    $day = (int) $data['dob_day'];
    $month = (int) $data['dob_month'];
    $year = (int) $data['dob_year'];
    $dateOfBirth = sprintf('%04d-%02d-%02d', $year, $month, $day);
    if (!checkdate($month, $day, $year) || $year < 1900 || $dateOfBirth > date('Y-m-d')) {
        $errors[] = 'Date of birth must be a real date from 1900 through today.';
    }
}

$genders = ['female', 'male', 'other', 'prefer-not-to-say'];
if (!in_array($data['gender'], $genders, true)) {
    $errors[] = 'Select a valid gender option.';
}
$states = [
    'Australia' => ['VIC', 'NSW', 'QLD', 'NT', 'WA', 'SA', 'TAS', 'ACT'],
    'Vietnam' => [
        'Ha Noi', 'TP Ho Chi Minh', 'Hai Phong', 'Da Nang', 'Hue', 'Can Tho',
        'An Giang', 'Bac Ninh', 'Ca Mau', 'Cao Bang', 'Dak Lak', 'Dien Bien',
        'Dong Nai', 'Dong Thap', 'Gia Lai', 'Ha Tinh', 'Hung Yen', 'Khanh Hoa',
        'Lai Chau', 'Lam Dong', 'Lang Son', 'Lao Cai', 'Nghe An', 'Ninh Binh',
        'Phu Tho', 'Quang Ngai', 'Quang Ninh', 'Quang Tri', 'Son La', 'Tay Ninh',
        'Thai Nguyen', 'Thanh Hoa', 'Tuyen Quang', 'Vinh Long'
    ]
];
if (!isset($states[$data['country']])) {
    $errors[] = 'Select Australia or Vietnam.';
} else {
    if (!in_array($data['state'], $states[$data['country']], true)) {
        $errors[] = 'Select a state, province or city belonging to the selected country.';
    }
    $postcodePattern = $data['country'] === 'Australia' ? '/\A[0-9]{4}\z/' : '/\A[0-9]{5}\z/';
    if (!preg_match($postcodePattern, $data['postcode'])) {
        $errors[] = 'Postcode must contain 4 digits for Australia or 5 digits for Vietnam.';
    }
}
foreach (['street' => 'Street address', 'suburb' => 'Suburb or town'] as $field => $label) {
    if (!preg_match('/\A.{1,40}\z/us', $data[$field])) {
        $errors[] = $label . ' is required and must not exceed 40 characters.';
    }
}
if (!preg_match('/\A.{1,100}\z/us', $data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Enter a valid email address of no more than 100 characters.';
}
if (!preg_match('/\A[0-9]{8,12}\z/', $data['phone'])) {
    $errors[] = 'Phone number must contain 8 to 12 digits without spaces or symbols.';
}
if (strlen($data['otherskills']) > 65535) {
    $errors[] = 'Other skills must not exceed 65,535 bytes.';
}

$allowedSkills = [
    'html-css', 'javascript', 'ux-ui-design', 'accessibility',
    'sql', 'seo', 'product-listings', 'analytics'
];
$skills = [];
$submittedSkills = $_POST['skills'] ?? [];
if (!is_array($submittedSkills) || !$submittedSkills) {
    $errors[] = 'Select at least one valid skill.';
} else {
    foreach ($submittedSkills as $skill) {
        if (!is_string($skill)) {
            $errors[] = 'Invalid skill selection.';
            continue;
        }
        $skill = trim(stripslashes($skill));
        if (!in_array($skill, $allowedSkills, true)) {
            $errors[] = 'Invalid skill selection.';
        } else {
            $skills[] = $skill;
        }
    }
    $skills = array_values(array_unique($skills));
}

function e($text)
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$eoiNumber = null;
$saveFailed = false;
if (!$errors) {
    require_once 'settings.php';
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = null;
    $stmt = null;
    try {
        $conn = mysqli_connect($host, $user, $password, $database);
        mysqli_set_charset($conn, 'utf8mb4');
        mysqli_query($conn, "CREATE TABLE IF NOT EXISTS eoi (
            EOInumber INT UNSIGNED NOT NULL AUTO_INCREMENT,
            job_reference CHAR(5) NOT NULL,
            first_name VARCHAR(20) NOT NULL,
            last_name VARCHAR(20) NOT NULL,
            date_of_birth DATE NOT NULL,
            gender ENUM('female','male','other','prefer-not-to-say') NOT NULL,
            country ENUM('Vietnam','Australia') NOT NULL,
            street_address VARCHAR(40) NOT NULL,
            suburb VARCHAR(40) NOT NULL,
            state VARCHAR(20) NOT NULL,
            postcode VARCHAR(5) NOT NULL,
            email VARCHAR(100) NOT NULL,
            phone VARCHAR(12) NOT NULL,
            skills SET('html-css','javascript','ux-ui-design','accessibility',
                       'sql','seo','product-listings','analytics') NOT NULL,
            other_skills TEXT NULL,
            status ENUM('New','Current','Final') NOT NULL DEFAULT 'New',
            submitted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (EOInumber),
            INDEX idx_eoi_job (job_reference),
            INDEX idx_eoi_name (last_name, first_name),
            INDEX idx_eoi_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $stmt = mysqli_prepare($conn, 'INSERT INTO eoi (
            job_reference, first_name, last_name, date_of_birth, gender, country,
            street_address, suburb, state, postcode, email, phone, skills, other_skills
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $skillList = implode(',', $skills);
        mysqli_stmt_bind_param(
            $stmt,
            'ssssssssssssss',
            $data['jobref'],
            $data['firstname'],
            $data['lastname'],
            $dateOfBirth,
            $data['gender'],
            $data['country'],
            $data['street'],
            $data['suburb'],
            $data['state'],
            $data['postcode'],
            $data['email'],
            $data['phone'],
            $skillList,
            $data['otherskills']
        );
        mysqli_stmt_execute($stmt);
        $eoiNumber = mysqli_insert_id($conn);
    } catch (mysqli_sql_exception $exception) {
        $saveFailed = true;
    } finally {
        if ($stmt) {
            mysqli_stmt_close($stmt);
        }
        if ($conn) {
            mysqli_close($conn);
        }
    }
}

if ($errors) {
    http_response_code(422);
} elseif ($saveFailed) {
    http_response_code(503);
}

$pageTitle = 'Application | SwinBURN';
$currentPage = 'apply';
include 'code_modules/header.php';
?>
<main id="main">
    <h1>Job application</h1>
    <?php if ($errors): ?>
        <h2>Please correct the following errors</h2>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <?php if ($eoiNumber !== null): ?>
        <p>Your application has been submitted successfully.</p>
        <p>EOInumber: <strong><?= e((string) $eoiNumber) ?></strong></p>
    <?php else: ?>
        <p>Your application has not been saved.</p>
        <?php if ($saveFailed): ?>
            <p>The application service is unavailable. Please try again later.</p>
        <?php endif; ?>
    <?php endif; ?>
    <p><a href="apply.php">Return to the application form</a></p>
</main>
<?php include 'code_modules/footer.php'; ?>
