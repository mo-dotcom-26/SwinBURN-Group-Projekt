<?php
// ============================================
// SwinBURN - About Page
// Project 2: Server-Side & Dynamic Web Programming
// Member: Nguyễn Duy Mạnh
// ============================================

$pageTitle = 'About | SwinBURN - Study Equipment & Tools';
$currentPage = 'about';

// Include the shared database settings file
require_once __DIR__ . '/settings.php';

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

// Load the shared header and navigation menu
require_once __DIR__ . '/header.inc';
?>

    <style>
        .member-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.25rem;
        }
        .member-card {
            background: #ffffff;
            border: 1px solid #d9dee7;
            border-left: 4px solid #1f3a5f;
            border-radius: 8px;
            padding: 1rem 1.25rem;
        }
        .member-card h3 { margin-top: 0; }
        .member-card blockquote {
            margin: 1rem 0 0;
            padding-left: 1rem;
            border-left: 3px solid #b93a32;
            font-style: italic;
        }
        .member-card .quote-translation {
            display: block;
            margin-top: 0.5rem;
            font-size: 0.9em;
            font-style: normal;
            color: #444444;
        }
        section[aria-labelledby="group-details"] ul,
        section[aria-labelledby="group-details"] ul ul {
            list-style-type: disc;
        }
    </style>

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

            <div class="member-grid">
            <?php
            // Display member information dynamically from the database
            if ($result && $result->num_rows > 0) {
                while ($member = $result->fetch_assoc()) {
                    ?>
                    <article class="member-card">
                        <h3><?php echo htmlspecialchars($member['member_name']); ?></h3>

                        <p><strong>Project 1:</strong>
                            <?php echo htmlspecialchars($member['project1_contribution']); ?></p>

                        <p><strong>Project 2:</strong>
                            <?php echo htmlspecialchars($member['project2_contribution']); ?></p>

                        <blockquote lang="<?php echo htmlspecialchars($member['quote_language']); ?>">
                            “<?php echo htmlspecialchars($member['quote_original']); ?>”
                            <span class="quote-translation">English: “<?php echo htmlspecialchars($member['quote_translation']); ?>”</span>
                        </blockquote>
                    </article>
                    <?php
                }
            } else {
                echo '<p>No member contribution information is currently available.</p>';
            }

            // Close the database connection
            $conn->close();
            ?>
            </div>
        </section>

        <!-- Team photo section -->
        <section aria-labelledby="team-photo">
            <h2 id="team-photo">Our Team</h2>

            <!-- Figure and figcaption used for the group photo -->
            <figure class="team-photo">
                <img src="images/swinburn.jpg" alt="Group photo of the SwinBURN project team" width="600">
                <figcaption>The SwinBURN project team</figcaption>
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

<?php
// Load the shared footer and close the HTML document
require_once __DIR__ . '/footer.inc';
?>
