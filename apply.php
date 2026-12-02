<!doctype html>
<!--
  ==========================================================================
  Author: Nhat Nam
  Student ID: 106214409

  Part 2: this page is the Apply page of the dynamic site.
  The form posts to process_eoi.php, which validates the data on the server
  and saves it in the "eoi" table. The browser does not validate anything
  (the form has novalidate and no required/pattern attributes).

  Page structure:
  1. header   - shared navigation menu
  2. main     - intro text, inclusion section, application form
  3. footer   - Jira link, GitHub link and email link

  Styling: shared styles come from the shared stylesheet (styleSwin.css).
  This page only has one small embedded style block and one inline style.
  ==========================================================================
-->
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- Short summary of the page, shown by search engines -->
    <meta
      name="description"
      content="Apply for a technical or user experience role at SwinBURN, an online retail platform hiring in Australia and Vietnam."
    />
    <meta name="author" content="Nhat Nam" />
    <title>Apply | SwinBURN</title>
    <!-- Shared stylesheet used by every page of the site -->
    <link rel="stylesheet" href="styleSwin.css" />

    <!-- Embedded CSS example (page-specific, kept short on purpose) -->
    <!-- Embedded CSS: styles the small grey help text (hints) under form fields -->
    <style>
      .form-hint {
        font-size: 0.85rem;
        color: #555555;
      }

      /* Date of birth: day, month and year boxes sit side by side (Flexbox) */
      .dob-fields {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem 1rem;
      }

      /* Day and month boxes are short, the year box a bit wider */
      .dob-item {
        flex: 0 1 6rem;
      }

      .dob-item:last-child {
        flex-basis: 8rem;
      }

      /* Number boxes use the same look as the other text boxes */
      .dob-item input {
        width: 100%;
        padding: 0.6rem 0.75rem;
        font-family: inherit;
        font-size: 1rem;
        border: 1px solid var(--border);
        border-radius: 4px;
        background-color: var(--white);
      }
    </style>
  </head>
  <body>
    <!--
        Some parts of this code were generated or adapted using Claude (Anthropic, Claude Sonnet 5.5, October 2026).
        All code was reviewed, tested and adjusted by the author (Nhat Nam) before submission.
    -->

    <!-- ===== HEADER: common navigation menu, same on every page ===== -->
    <header>
      <!-- aria-label tells screen readers what this navigation is for -->
      <nav aria-label="Main navigation">
        <a class="logo-link" href="index.php"><img class="logo" src="images/logo.png" alt="SwinBURN logo - go to the Home page"></a>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="jobs.php">Jobs</a>
        <!-- aria-current="page" marks the page the visitor is on; the shared stylesheet highlights it -->
        <a href="apply.php" aria-current="page">Apply</a>
      </nav>
    </header>

    <!-- ===== MAIN: the unique content of this page ===== -->
    <main>
      <h1>Apply to SwinBURN</h1>
      <!-- Intro text: explains who can apply and links to the Jobs page for the reference number -->
      <p>
        Ready to help shape the future of online retail? SwinBURN is hiring in
        Vietnam and Australia. Fill in the form below to apply for one of our
        technical or user experience roles. You can find the job reference
        number on the <a href="jobs.php">Jobs page</a>. All fields except
        "Other skills" are required.
      </p>

      <!-- Inline CSS example: border colour set directly on this element -->
      <!--
        INCLUSION SECTION 
        Explains why we include the acknowledgements: we hire in both Australia
        and Vietnam, so we acknowledge the First Peoples of both countries.
      -->
      <section
        class="inclusion-note"
        aria-labelledby="inclusion-heading"
        style="border-left: 6px solid #c0392b"
      >
        <h2 id="inclusion-heading">Our commitment to inclusion</h2>
        <!-- Why this section exists and who we encourage to apply -->
        <p>
          SwinBURN is an online retail company with teams and applicants in both
          Vietnam and Australia. Because of this, we acknowledge the First
          Peoples of both countries on this page, which is where new team
          members first meet us. We encourage applications from Aboriginal and
          Torres Strait Islander peoples in Australia and from people of all 54
          ethnic groups in Vietnam, and we are working towards a workplace and
          an online platform that are accessible, culturally safe and welcoming
          to everyone.
        </p>

        <h3>Acknowledgement of Country (Australia)</h3>
        <p>
          SwinBURN acknowledges the Traditional Owners of the lands on which we
          live and work across Australia, and pays respect to Elders past and
          present. We recognise the continuing connection of Aboriginal and
          Torres Strait Islander peoples to land, waters and community, and we
          are committed to reconciliation and to supporting First Nations
          communities.
        </p>

        <h3>Acknowledgement of Country (Vietnam)</h3>
        <p>
          We honour and celebrate the rich tapestry of Vietnam's Indigenous
          peoples, encompassing 54 distinct ethnic groups, including the Kinh,
          Tay, Thai, Muong, Co Tu, Ede, Khmer, Hmong, Cham and many others,
          whose ancestral stewardship of this land spans millennia.
        </p>
        <p>
          We pay our deepest respect to our ancestors past, present and future
          for preserving Vietnam's cultures, history, timeless traditions and
          deep spiritual connection to its mountains, rivers, seas and forests.
        </p>
        <p>
          We recognise their enduring heritage, resilience and invaluable
          contributions to the nation's diverse identity, committing to learn
          from and uplift their stories with reverence and gratitude.
        </p>
        <!-- What we expect from future employees -->
        <p>
          These are our values as SwinBURN and we expect you to uphold them as
          our employees. We kindly request our employees-to-be, to educate
          themselves on these cultures to enhance their fit with our company.
        </p>
      </section>

      <!-- ===== APPLICATION FORM SECTION ===== -->
      <section aria-labelledby="form-heading">
        <h2 id="form-heading">Job application form</h2>

        <form
          id="apply-form"
          action="process_eoi.php"
          method="post"
          novalidate
        >
          <!-- GROUP 1: Position - which job the candidate is applying for -->
          <fieldset class="form-section">
            <legend>Position</legend>
            <div class="form-row">
              <label for="jobref">Job reference number</label>
              <!--
                Job reference number: exactly 5 letters or numbers (for example
                MKT01). The server (process_eoi.php) checks this rule; the
                browser does not.
                title shows a short tooltip on hover.
                aria-describedby links the input to the hint text below it.
              -->
              <input
                type="text"
                id="jobref"
                name="jobref"
                placeholder="e.g. MKT01"
                aria-describedby="jobref-hint"
                title="Exactly 5 letters or numbers"
              />
              <span id="jobref-hint" class="form-hint"
                >Exactly 5 letters or numbers.</span
              >
            </div>
          </fieldset>

          <!-- GROUP 2: Personal details - name, date of birth and gender -->
          <fieldset class="form-section">
            <legend>Personal details</legend>

            <!-- \p{L} matches any letter, so Vietnamese names with accents (e.g. Nguyễn) are accepted -->
            <!--
              First name: letters only, maximum 20 characters.
              The server accepts any letter (including accented ones) and
              spaces, so names like "Nhật Nam" are accepted.
              autocomplete="given-name" lets the browser autofill this field.
            -->
            <div class="form-row">
              <label for="firstname">First name</label>
              <input
                type="text"
                id="firstname"
                name="firstname"
                autocomplete="given-name"
                aria-describedby="firstname-hint"
                title="Letters only, maximum 20 characters"
              />
              <span id="firstname-hint" class="form-hint"
                >Letters only, maximum 20 characters.</span
              >
            </div>

            <!-- Last name: same rules as first name (letters only, max 20) -->
            <div class="form-row">
              <label for="lastname">Last name</label>
              <input
                type="text"
                id="lastname"
                name="lastname"
                autocomplete="family-name"
                aria-describedby="lastname-hint"
                title="Letters only, maximum 20 characters"
              />
              <span id="lastname-hint" class="form-hint"
                >Letters only, maximum 20 characters.</span
              >
            </div>

            <!--
              Date of birth in the order dd/mm/yyyy.
              The date is typed as numbers in three separate boxes (day, month,
              year), so the visitor never has to type the "/" characters and the
              order is the same on every browser (type="date" changes its order
              depending on the browser language).
              Each box is a text box with inputmode="numeric" (number keypad on
              phones). The server checks the ranges (day 1-31, month 1-12,
              year 1900-2026) and joins the three values into one DATE for
              the eoi table.
              The three boxes are grouped in a fieldset with a legend, like the
              Gender group below. The layout (.dob-fields) is in the embedded CSS.
            -->
            <fieldset class="form-row radio-group">
              <legend>Date of birth (dd/mm/yyyy)</legend>
              <div class="dob-fields">
                <div class="dob-item">
                  <label for="dob-day">Day</label>
                  <input
                    type="text" inputmode="numeric"
                    id="dob-day"
                    name="dob_day"
                    placeholder="dd"
                    inputmode="numeric"
                    autocomplete="bday-day"
                    title="Day: a number from 1 to 31"
                  />
                </div>
                <div class="dob-item">
                  <label for="dob-month">Month</label>
                  <input
                    type="text" inputmode="numeric"
                    id="dob-month"
                    name="dob_month"
                    placeholder="mm"
                    inputmode="numeric"
                    autocomplete="bday-month"
                    title="Month: a number from 1 to 12"
                  />
                </div>
                <div class="dob-item">
                  <label for="dob-year">Year</label>
                  <input
                    type="text" inputmode="numeric"
                    id="dob-year"
                    name="dob_year"
                    placeholder="yyyy"
                    inputmode="numeric"
                    autocomplete="bday-year"
                    title="Year: a four-digit number, for example 2003"
                  />
                </div>
              </div>
            </fieldset>

            <!--
              Gender: radio buttons grouped in a fieldset with a legend
              (required by the brief). All radios share name="gender", so only
              one can be picked. The server rejects the form if none is chosen.
            -->
            <fieldset class="form-row radio-group">
              <legend>Gender</legend>
              <div class="radio-options">
                <label for="gender-female">
                  <input
                    type="radio"
                    id="gender-female"
                    name="gender"
                    value="female"
                  />
                  Female
                </label>
                <label for="gender-male">
                  <input
                    type="radio"
                    id="gender-male"
                    name="gender"
                    value="male"
                  />
                  Male
                </label>
                <label for="gender-other">
                  <input
                    type="radio"
                    id="gender-other"
                    name="gender"
                    value="other"
                  />
                  Other
                </label>
                <label for="gender-nosay">
                  <input
                    type="radio"
                    id="gender-nosay"
                    name="gender"
                    value="prefer-not-to-say"
                  />
                  Prefer not to say
                </label>
              </div>
            </fieldset>
          </fieldset>

          <!--
            GROUP 3: Address
            Our applicants can live in Vietnam or Australia, so this section
            has a country choice, one combined "State / Province / City"
            dropdown and a postcode field that accepts 4 or 5 digits.
          -->
          <fieldset class="form-section">
            <legend>Address</legend>

            <!-- Country: Vietnam or Australia -->
            <div class="form-row">
              <label for="country">Country</label>
              <select
                id="country"
                name="country"
                autocomplete="country-name"
              >
                <!-- Empty value means nothing chosen yet; the server rejects it -->
                <option value="">Please select</option>
                <option value="Vietnam">Vietnam</option>
                <option value="Australia">Australia</option>
              </select>
            </div>

            <!-- Street address: maximum 40 characters (title shows a tooltip on hover) -->
            <div class="form-row">
              <label for="street">Street address</label>
              <input
                type="text"
                id="street"
                name="street"
                autocomplete="address-line1"
                title="Maximum 40 characters"
              />
            </div>

            <!-- Suburb/Town: maximum 40 characters -->
            <div class="form-row">
              <label for="suburb">Suburb/Town</label>
              <input
                type="text"
                id="suburb"
                name="suburb"
                autocomplete="address-level2"
                title="Maximum 40 characters"
              />
            </div>

            <!--
              State / Province / City dropdown.
              One dropdown for both countries, split into groups with optgroup:
              - Australia: the 8 states and territories by the brief
              - Vietnam: 6 centrally governed cities and 28 provinces
              Without JavaScript the list cannot change depending on the
              country, so all options are shown and the hint text explains
              which group to use.
            -->
            <div class="form-row">
              <label for="state">State / Province / City</label>
              <select
                id="state"
                name="state"
                aria-describedby="state-hint"
              >
                <option value="">Please select</option>

                <!-- Australian states and territories -->
                <optgroup label="Australia (state or territory)">
                  <option value="VIC">VIC</option>
                  <option value="NSW">NSW</option>
                  <option value="QLD">QLD</option>
                  <option value="NT">NT</option>
                  <option value="WA">WA</option>
                  <option value="SA">SA</option>
                  <option value="TAS">TAS</option>
                  <option value="ACT">ACT</option>
                </optgroup>

                <!-- Vietnam: centrally governed cities -->
                <optgroup label="Vietnam (centrally governed cities)">
                  <option value="Ha Noi">Ha Noi</option>
                  <option value="TP Ho Chi Minh">TP Ho Chi Minh</option>
                  <option value="Hai Phong">Hai Phong</option>
                  <option value="Da Nang">Da Nang</option>
                  <option value="Hue">Hue</option>
                  <option value="Can Tho">Can Tho</option>
                </optgroup>

                <!-- Vietnam: provinces (listed in alphabetical order) -->
                <optgroup label="Vietnam (provinces)">
                  <option value="An Giang">An Giang</option>
                  <option value="Bac Ninh">Bac Ninh</option>
                  <option value="Ca Mau">Ca Mau</option>
                  <option value="Cao Bang">Cao Bang</option>
                  <option value="Dak Lak">Dak Lak</option>
                  <option value="Dien Bien">Dien Bien</option>
                  <option value="Dong Nai">Dong Nai</option>
                  <option value="Dong Thap">Dong Thap</option>
                  <option value="Gia Lai">Gia Lai</option>
                  <option value="Ha Tinh">Ha Tinh</option>
                  <option value="Hung Yen">Hung Yen</option>
                  <option value="Khanh Hoa">Khanh Hoa</option>
                  <option value="Lai Chau">Lai Chau</option>
                  <option value="Lam Dong">Lam Dong</option>
                  <option value="Lang Son">Lang Son</option>
                  <option value="Lao Cai">Lao Cai</option>
                  <option value="Nghe An">Nghe An</option>
                  <option value="Ninh Binh">Ninh Binh</option>
                  <option value="Phu Tho">Phu Tho</option>
                  <option value="Quang Ngai">Quang Ngai</option>
                  <option value="Quang Ninh">Quang Ninh</option>
                  <option value="Quang Tri">Quang Tri</option>
                  <option value="Son La">Son La</option>
                  <option value="Tay Ninh">Tay Ninh</option>
                  <option value="Thai Nguyen">Thai Nguyen</option>
                  <option value="Thanh Hoa">Thanh Hoa</option>
                  <option value="Tuyen Quang">Tuyen Quang</option>
                  <option value="Vinh Long">Vinh Long</option>
                </optgroup>
              </select>
              <span id="state-hint" class="form-hint"
                >Australia: choose a state or territory. Vietnam: choose your
                province or city.</span
              >
            </div>

            <!--
              Postcode: digits only, 4 digits for Australia or 5 digits for Vietnam. accepts 4 or 5 digits.
              inputmode="numeric" shows the number keypad on phones.
              Checking that the length matches the chosen country would need
              JavaScript, so it is explained in the hint text instead.
            -->
            <div class="form-row">
              <label for="postcode">Postcode</label>
              <input
                type="text"
                id="postcode"
                name="postcode"
                inputmode="numeric"
                autocomplete="postal-code"
                aria-describedby="postcode-hint"
                title="4 digits for Australia, 5 digits for Vietnam"
              />
              <span id="postcode-hint" class="form-hint"
                >4 digits for Australia, 5 digits for Vietnam.</span
              >
            </div>
          </fieldset>

          <!-- GROUP 4: Contact details - email and phone number -->
          <fieldset class="form-section">
            <legend>Contact details</legend>

            <!-- Email: the server checks the email format (the browser does not) -->
            <div class="form-row">
              <label for="email">Email</label>
              <input
                type="text"
                id="email"
                name="email"
                placeholder="name@example.com"
                autocomplete="email"
                title="Enter a valid email address"
              />
            </div>

            <!--
              Phone number: 8 to 12 digits, no spaces or symbols.
              type="tel" shows a phone keypad on mobile devices. = between 8 and 12 digits.
            -->
            <div class="form-row">
              <label for="phone">Phone number</label>
              <input
                type="tel"
                id="phone"
                name="phone"
                inputmode="numeric"
                autocomplete="tel"
                aria-describedby="phone-hint"
                title="8 to 12 digits, no spaces"
              />
              <span id="phone-hint" class="form-hint"
                >8 to 12 digits, no spaces.</span
              >
            </div>
          </fieldset>

          <!--
            GROUP 5: Skills (checkboxes)
            All checkboxes use name="skills[]" so the server receives the
            ticked skills as a list. The server checks that at least one skill
            is ticked and that every value is one of the allowed skills. The
            first checkbox (HTML5 and CSS3) is ticked by default because it is
            needed for every role.
            The layout of the checkboxes (.checkbox-options, a CSS Grid) is
            in the shared stylesheet.
          -->
          <fieldset class="form-section">
            <legend>Skills</legend>
            <p class="form-hint">
              Tick all the skills that apply to you. HTML5 and CSS3 is
              for every role.
            </p>

            <div class="checkbox-options">
              <label for="skill-html">
                <input
                  type="checkbox"
                  id="skill-html"
                  name="skills[]"
                  value="html-css"
                  checked
                />
                HTML5 and CSS3
              </label>
              <label for="skill-js">
                <input
                  type="checkbox"
                  id="skill-js"
                  name="skills[]"
                  value="javascript"
                />
                JavaScript
              </label>
              <label for="skill-ux">
                <input
                  type="checkbox"
                  id="skill-ux"
                  name="skills[]"
                  value="ux-ui-design"
                />
                UX/UI design
              </label>
              <label for="skill-a11y">
                <input
                  type="checkbox"
                  id="skill-a11y"
                  name="skills[]"
                  value="accessibility"
                />
                Web accessibility (WCAG)
              </label>
              <label for="skill-sql">
                <input
                  type="checkbox"
                  id="skill-sql"
                  name="skills[]"
                  value="sql"
                />
                SQL and databases
              </label>
              <label for="skill-seo">
                <input
                  type="checkbox"
                  id="skill-seo"
                  name="skills[]"
                  value="seo"
                />
                SEO
              </label>
              <label for="skill-catalogue">
                <input
                  type="checkbox"
                  id="skill-catalogue"
                  name="skills[]"
                  value="product-listings"
                />
                Product listing management
              </label>
              <label for="skill-analytics">
                <input
                  type="checkbox"
                  id="skill-analytics"
                  name="skills[]"
                  value="analytics"
                />
                Customer analytics
              </label>
            </div>
          </fieldset>

          <!--
            Other skills: the only optional field (a textarea that may be left empty).
            It sits in its own fieldset with a legend so its heading looks the
            same as the other groups (Skills, Contact details, and so on).
          -->
          <fieldset class="form-section">
            <legend>Other skills</legend>
            <div class="form-row">
              <label for="otherskills">Describe your other skills</label>
              <textarea
                id="otherskills"
                name="otherskills"
                rows="5"
                placeholder="Tell us about any other skills or experience (optional)"
              ></textarea>
            </div>
          </fieldset>

          <!-- Buttons: submit sends the form, reset clears every field -->
          <div class="form-buttons">
            <button type="submit">Submit application</button>
            <button type="reset">Reset form</button>
          </div>
        </form>
      </section>
    </main>

    <!-- ===== FOOTER: Jira link, GitHub link and email (same on every page) ===== -->
    <footer>
      <p>
        <a
          href="https://group-project-cos10026.atlassian.net/jira/software/projects/SCRUM/boards/1"
          >Jira project</a
        >
        |
        <a href="https://github.com/mo-dotcom-26/SwinBURN-Group-Projekt"
          >GitHub repository</a
        >
        |
        <!-- mailto: opens the visitor's email app. The address is a placeholder for now -->
        <a href="mailto:info@swinburn.com">info@swinburn.com</a>
      </p>
      <p>&copy; 2026 SwinBURN</p>
    </footer>
  </body>
</html>
