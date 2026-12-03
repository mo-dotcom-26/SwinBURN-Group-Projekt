-- ============================================================================
-- SwinBURN - Expression of Interest table
-- Author : Nguyen Nhat Nam (106214409)   Jira: eoi table (apply.php)
-- Run in phpMyAdmin / mysql on the local server (XAMPP/MAMP: user root, NO password).
-- Select the group database first; the name lives in settings.php.
-- ============================================================================

-- WARNING: this line deletes the table and all its rows. Only import on a fresh database.
DROP TABLE IF EXISTS eoi;

CREATE TABLE eoi (
  -- Auto-generated number shown to the applicant after a successful submit
  EOInumber      INT UNSIGNED NOT NULL AUTO_INCREMENT,

  -- Position
  job_reference  CHAR(5)      NOT NULL,                       -- jobref: exactly 5 letters/digits

  -- Personal details
  first_name     VARCHAR(20)  NOT NULL,                       -- firstname: letters, max 20
  last_name      VARCHAR(20)  NOT NULL,                       -- lastname : letters, max 20
  date_of_birth  DATE         NOT NULL,                       -- dob_day + dob_month + dob_year -> yyyy-mm-dd
  gender         ENUM('female','male','other','prefer-not-to-say') NOT NULL,

  -- Address
  country        ENUM('Vietnam','Australia') NOT NULL,
  street_address VARCHAR(40)  NOT NULL,                       -- street : max 40
  suburb         VARCHAR(40)  NOT NULL,                       -- suburb : max 40
  state          VARCHAR(20)  NOT NULL,                       -- AU state OR VN province/city (e.g. 'TP Ho Chi Minh')
  postcode       VARCHAR(5)   NOT NULL,                       -- 4 digits (AU) or 5 digits (VN); VARCHAR keeps leading 0 (NT 0800)

  -- Contact details
  email          VARCHAR(100) NOT NULL,
  phone          VARCHAR(12)  NOT NULL,                       -- 8-12 digits

  -- Skills: one SET column = the skills[] checkboxes; store as 'html-css,sql,seo'
  skills         SET('html-css','javascript','ux-ui-design','accessibility',
                     'sql','seo','product-listings','analytics') NOT NULL,
  other_skills   TEXT         NULL,                           -- optional textarea (otherskills)

  -- Workflow status managed by the HR manager (manage.php)
  status         ENUM('New','Current','Final') NOT NULL DEFAULT 'New',

  -- Extra (HD): when the application arrived
  submitted_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (EOInumber),
  -- Indexes: manage.php lists/deletes by job reference and searches by name
  INDEX idx_eoi_job    (job_reference),
  INDEX idx_eoi_name   (last_name, first_name),
  INDEX idx_eoi_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- utf8mb4 so Vietnamese names such as "Nguyễn Nhật Nam" are stored correctly.

-- ---------------------------------------------------------------------------
-- Fictional demo rows (one per status) for testing manage.php and the live demo.
-- Delete this whole INSERT if you do not want sample data.
-- job_reference values must match the codes on jobs.php
-- ---------------------------------------------------------------------------
INSERT INTO eoi
  (job_reference, first_name, last_name, date_of_birth, gender, country,
   street_address, suburb, state, postcode, email, phone, skills, other_skills, status)
VALUES
  ('MKT01','Lan Anh','Nguyễn','2000-01-15','female','Vietnam',
   '12 Nguyen Hue','District 1','TP Ho Chi Minh','70000','lan.anh@example.com','0901234567',
   'html-css,sql,accessibility','Comfortable with Git and Jira.','New'),
  ('SEC02','Emma','Wilson','1999-11-21','female','Australia',
   '45 Collins St','Melbourne','VIC','3000','emma@example.com','0412345678',
   'html-css,javascript,ux-ui-design','', 'Current'),
  ('SAL03','Minh','Tran','2001-07-15','prefer-not-to-say','Vietnam',
   '8 Tran Phu','Hai Chau','Da Nang','55000','minh@example.com','0987654321',
   'html-css,seo,analytics',NULL,'Final');
