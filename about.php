<?php
/**
 * about.php
 * About Us page for the SwinBURN recruitment website.
 *
 * Author: Nguyen Duy Manh
 * Purpose: Displays team information, fun facts, team photo,
 * Acknowledgement of Country and member contributions.
 *
 * Part 2 update:
 * - Converted from about.html to about.php.
 * - Uses shared header and footer include files.
 * - Retrieves member contributions from the about database table.
 * - Displays member contributions dynamically using PHP and MySQLi.
 */

// Include database settings.
require_once 'settings.php';

// Set the page title for the shared header.
$page_title = "About Us | SwinBURN Careers";

// Include the shared header and navigation menu.
require_once 'includes/header.inc';

// Create a database connection using MySQLi.
@$conn = new mysqli($db_host, $db_user, $db_password, $db_name);

// Check whether the database connection was successful.
if ($conn->connect_error) {
    echo "<main><section class='error-message'>";
    echo "<h1>Database Connection Error</h1>";
    echo "<p>Sorry, the member contributions could not be loaded at this time.</p>";
    echo "</section></main>";

    require_once 'includes/footer.inc';
    exit;
}

// Prepare an SQL query to retrieve member contributions.
$sql = "SELECT member_name, part1_contribution, part2_contribution,
        member_quote, quote_language, quote_translation
        FROM about
        ORDER BY member_id ASC";

// Execute the SQL query.
$result = $conn->query($sql);
?>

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

        <p style="color: #2563eb; font-weight: bold;">
            SwinBURN is an equal opportunity employer.
        </p>
    </section>

    <!-- Group information section -->
    <section aria-labelledby="group-details">
        <h2 id="group-details">Group Information</h2>

        <h3>Group Name and Class Time</h3>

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

    <!-- Dynamic team members and contributions section -->
    <section aria-labelledby="member-contributions">
        <h2 id="member-contributions">Team Members and Contributions</h2>

        <?php
        // Check whether any member records were retrieved.
        if ($result && $result->num_rows > 0) {
            echo "<dl>";

            // Display each member contribution from the database.
            while ($row = $result->fetch_assoc()) {
                $member_name = htmlspecialchars($row['member_name']);
                $part1 = htmlspecialchars($row['part1_contribution']);
                $part2 = htmlspecialchars($row['part2_contribution']);
                $quote = htmlspecialchars($row['member_quote']);
                $language = htmlspecialchars($row['quote_language']);
                $translation = htmlspecialchars($row['quote_translation']);

                echo "<dt><strong>" . $member_name . "</strong></dt>";

                echo "<dd>";
                echo "<strong>Project Part 1 Contribution:</strong> " . $part1;
                echo "</dd>";

                echo "<dd>";
                echo "<strong>Project Part 2 Contribution:</strong> " . $part2;
                echo "</dd>";

                echo "<dd lang='" . $language . "'>";
                echo "<strong>Quote:</strong> “" . $quote . "”";
                echo "</dd>";

                echo "<dd>";
                echo "<strong>English translation:</strong> “" . $translation . "”";
                echo "</dd>";
            }

            echo "</dl>";
        } else {
            echo "<p>No member contribution information is available at this time.</p>";
        }

        // Close the database connection.
        $conn->close();
        ?>
    </section>

    <!-- Team photo section -->
    <section aria-labelledby="team-photo">
        <h2 id="team-photo">Our Team</h2>

        <figure class="team-photo">
            <img src="images/swinburn.jpg" alt="Group photo of the SwinBURN project team" width="600">
            <figcaption>swinburnnn</figcaption>
        </figure>
    </section>

    <!-- Keep your existing fun-facts table here -->
    <section aria-labelledby="fun-facts">
        <h2 id="fun-facts">Fun Facts About Our Team</h2>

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

        <p>
            As SwinBURN recruits and works with people in Australia, we include
            this acknowledgement to recognise the Traditional Custodians of the
            lands on which we live, study, and work, and to support an inclusive
            recruitment environment.
        </p>

        <p>
            SwinBURN acknowledges the Traditional Custodians of the lands on which
            we live, study, and work. We pay respect to Aboriginal and Torres Strait
            Islander Elders past and present.
        </p>

        <p>
            We also encourage applications from Aboriginal and Torres Strait
            Islander peoples and are committed to creating an inclusive and
            respectful recruitment environment.
        </p>
    </section>
</main>

<?php
// Include the shared footer.
require_once 'includes/footer.inc';
?>
