<?php
// ============================================
// SwinBURN - About Page
// Project 2: Server-Side & Dynamic Web Programming
// Member: Nguyễn Duy Mạnh
// ============================================

// Include the shared database settings file
require_once 'settings.php';

// Create a database connection
$conn = new mysqli($host, $user, $password, $database);

// Stop the page if the database connection fails
if ($conn->connect_error) {
    die("Database connection failed.");
}

// Retrieve member contribution information from the about table
$sql = "SELECT member_name, project1_contribution, project2_contribution,
               quote_original, quote_translation, quote_language
        FROM about
        ORDER BY member_id";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Basic document information -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="About the SwinBURN recruitment website project team for COS10026 Semester 3, 2026.">
    <title>About Us | SwinBURN Careers</title>

    <!-- Link to the shared Swinburne stylesheet -->
    <link rel="stylesheet" href="styleSwin.css">

    <!-- Embedded CSS example for the About page -->
    <style>
        /* Embedded CSS: styles the team introduction box */
        .team-intro {
            background-color: #f4f7fb;
            border-left: 6px solid #2563eb;
            padding: 1.5rem;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <!-- Common navigation menu shared across all pages -->
    <header>
        <nav aria-label="Main navigation">
            <a class="logo-link" href="index.php"><img class="logo" src="images/logo.png" alt="SwinBURN logo - go to the Home page"></a>
            <a href="index.php">Home</a>
            <a href="about.php" aria-current="page">About</a>
            <a href="jobs.php">Jobs</a>
            <a href="apply.php">Apply</a>
        </nav>
    </header>

    <main>
        <!-- Page heading -->
        <h1>About Our Team</h1>

        <!-- Team introduction section -->
        <section class="team-intro" aria-labelledby="team-intro-heading">
            <h2 id="team-intro-heading">SwinBURN Web Development Team</h2>
            <p>
                We are the SwinBURN project team, developing a recruitment website
                for an e-commerce and digital retail platform. Our website aims to
                present clear job opportunities and support an accessible application
                process for future employees.
            </p>

            <!-- Inline CSS example: short highlighted statement -->
            <p style="color: #2563eb; font-weight: bold;">
                SwinBURN is an equal opportunity employer.
            </p>
        </section>

        <!-- Group information section -->
        <section aria-labelledby="group-details">
            <h2 id="group-details">Group Information</h2>

            <h3>Group Name and Class Time</h3>

            <!-- Nested list: group details -->
            <ul>
                <li>
                    Group Name: SwinBURN
                    <ul>
                        <li>Company: SwinBURN E-Commerce Platform</li>
                        <li>Unit: COS10026 Web Technology Project</li>
                        <li>Semester: Semester 3 of 2026</li>
                        <li>Class Day and Time: Saturday, 1:00 PM – 5:00 PM</li>
                    </ul>
                </li>
            </ul>
        </section>

        <!-- Team members, contributions and quotes section -->
        <section aria-labelledby="member-contributions">
            <h2 id="member-contributions">Team Members and Contributions</h2>

            <!-- Definition list used for member details -->
            <dl>
                <?php
                // Display member information dynamically from the database
                if ($result && $result->num_rows > 0) {
                    while ($member = $result->fetch_assoc()) {
                        ?>
                        <dt><strong><?php echo htmlspecialchars($member['member_name']); ?></strong></dt>

                        <dd>
                            Project 1 Contribution:
                            <?php echo htmlspecialchars($member['project1_contribution']); ?>
                        </dd>

                        <dd>
                            Project 2 Contribution:
                            <?php echo htmlspecialchars($member['project2_contribution']); ?>
                        </dd>

                        <dd lang="<?php echo htmlspecialchars($member['quote_language']); ?>">
                            Quote:
                            “<?php echo htmlspecialchars($member['quote_original']); ?>”
                        </dd>

                        <dd>
                            English translation:
                            “<?php echo htmlspecialchars($member['quote_translation']); ?>”
                        </dd>
                        <?php
                    }
                } else {
                    ?>
                    <dd>No member contribution information is currently available.</dd>
                    <?php
                }

                // Close the database connection
                $conn->close();
                ?>
            </dl>
        </section>

        <!-- Team photo section -->
        <section aria-labelledby="team-photo">
            <h2 id="team-photo">Our Team</h2>

            <!-- Figure and figcaption used for the group photo -->
            <figure class="team-photo">
                <img src="images/swinburn.jpg" alt="Group photo of the SwinBURN project team" width="600">
                <figcaption>swinburnnn</figcaption>
            </figure>
        </section>

        <!-- Fun facts table section -->
        <section aria-labelledby="fun-facts">
            <h2 id="fun-facts">Fun Facts About Our Team</h2>

            <!-- Table with caption and accessible table headings -->
            <table class="fun-facts-table">
                <caption>Fun facts about each member of the SwinBURN team</caption>

                <thead>
                    <tr>
                        <th scope="col">Member</th>
                        <th scope="col">Dream Job</th>
                        <th scope="col">Coding Snack</th>
                        <th scope="col">Hometown</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <th scope="row">Nguyễn Nguyên Thùy Trâm</th>
                        <td>UX Designer</td>
                        <td>Milk tea and biscuits</td>
                        <td>Da Nang, Vietnam</td>
                    </tr>

                    <tr>
                        <th scope="row">Nguyễn Thanh Tuấn</th>
                        <td>Back-end Developer</td>
                        <td>Coffee and croissant</td>
                        <td>Hue, Vietnam</td>
                    </tr>

                    <tr>
                        <th scope="row">Nguyễn Nhật Nam</th>
                        <td>Data Scientist</td>
                        <td>Ramen and Jajangmyeon</td>
                        <td>Da Nang, Vietnam</td>
                    </tr>

                    <tr>
                        <th scope="row">Nguyễn Duy Mạnh</th>
                        <td>Web Developer</td>
                        <td>Fruit and yoghurt</td>
                        <td>Da Nang, Vietnam</td>
                    </tr>

                    <tr>
                        <th scope="row">Moritz Campioni</th>
                        <td>Product Manager</td>
                        <td>Chocolate and coffee</td>
                        <td>Erfurt, Germany</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <!-- Acknowledgement of Country section -->
        <section aria-labelledby="acknowledgement">
            <h2 id="acknowledgement">Acknowledgement of Country</h2>

            <!-- Explanation of why this acknowledgement is included -->
            <p>
                As SwinBURN recruits and works with people in Australia, we include
                this acknowledgement to recognise the Traditional Custodians of the
                lands on which we live, study, and work, and to support an inclusive
                recruitment environment.
            </p>

            <p>
                SwinBURN acknowledges the Traditional Custodians of the lands on which
                we live, study, and work. We pay respect to Aboriginal and Torres
                Strait Islander Elders past and present.
            </p>

            <p>
                We also encourage applications from Aboriginal and Torres Strait
                Islander peoples and are committed to creating an inclusive and
                respectful recruitment environment.
            </p>
        </section>
    </main>

    <!-- Common footer used across the website -->
    <footer>
        <div>
            <a href="https://group-project-cos10026.atlassian.net/jira/software/projects/SCRUM/boards/1?filter=&groupBy=none" target="_blank">Jira Project</a>
            |
            <a href="https://github.com/mo-dotcom-26/SwinBURN-Group-Projekt" target="_blank">GitHub Repository</a>
            |
            <a href="mailto:info@swinburn.com">info@swinburn.com</a>
        </div>
        <p>&copy; 2026 SwinBURN</p>
    </footer>
</body>
</html>
