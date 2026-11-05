-- =====================================================================
-- Stemadvies database (MySQL 8.0.16+)
-- Stores parties, statements, party positions and backoffice logins.
-- No voter data is stored: answers are calculated on the fly.
-- =====================================================================

-- ---------------------------------------------------------------------
-- Lookup tables
-- ---------------------------------------------------------------------

CREATE TABLE stemwijzer_roles (
  id   TINYINT UNSIGNED PRIMARY KEY,
  name VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE stemwijzer_axes (
  id        TINYINT UNSIGNED PRIMARY KEY,
  name      VARCHAR(30) NOT NULL UNIQUE,   -- internal name
  label_min VARCHAR(30) NOT NULL,          -- compass label at -1
  label_max VARCHAR(30) NOT NULL           -- compass label at +1
) ENGINE=InnoDB;

CREATE TABLE stemwijzer_categories (
  id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE         -- e.g. "Wonen"
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Main tables
-- ---------------------------------------------------------------------

CREATE TABLE stemwijzer_parties (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,        -- "GroenLinks-PvdA"
  short_name VARCHAR(20)  NOT NULL,        -- "GL-PvdA" (Afkorting)
  website    VARCHAR(255) NULL,
  logo_path  VARCHAR(255) NULL,
  is_active  TINYINT(1)   NOT NULL DEFAULT 1,
  sort_order INT          NOT NULL DEFAULT 0,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE stemwijzer_users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  role_id       TINYINT UNSIGNED NOT NULL,
  party_id      INT UNSIGNED NULL,               -- NULL for super admin, required for party accounts
  username      VARCHAR(50)  NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,           -- PHP password_hash(), never plain text
  is_active     TINYINT(1)   NOT NULL DEFAULT 1, -- "Portaaltoegang" checkbox
  last_login_at TIMESTAMP    NULL,
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_users_role  FOREIGN KEY (role_id)  REFERENCES stemwijzer_roles(id),
  CONSTRAINT fk_users_party FOREIGN KEY (party_id) REFERENCES stemwijzer_parties(id) ON DELETE CASCADE,
  CONSTRAINT uq_users_party UNIQUE (party_id),   -- one login per party
  CONSTRAINT ck_users_role_party CHECK (
    (role_id = 1 AND party_id IS NULL) OR (role_id = 2 AND party_id IS NOT NULL)
  )
) ENGINE=InnoDB;

CREATE TABLE stemwijzer_statements (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NOT NULL,
  axis_id     TINYINT UNSIGNED NOT NULL,          -- which compass axis this statement affects
  axis_dir    TINYINT NOT NULL,                   -- +1: agreeing moves toward label_max, -1: toward label_min
  weight      DECIMAL(3,1) NOT NULL DEFAULT 1.0,  -- optional: some statements count more
  text        VARCHAR(500) NOT NULL,
  is_active   TINYINT(1)   NOT NULL DEFAULT 1,
  sort_order  INT          NOT NULL DEFAULT 0,
  created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_statements_category FOREIGN KEY (category_id) REFERENCES stemwijzer_categories(id),
  CONSTRAINT fk_statements_axis     FOREIGN KEY (axis_id)     REFERENCES stemwijzer_axes(id),
  CONSTRAINT ck_statements_dir      CHECK (axis_dir IN (-1, 1)),
  CONSTRAINT ck_statements_weight   CHECK (weight > 0),
  INDEX idx_statements_active (is_active, sort_order)
) ENGINE=InnoDB;

CREATE TABLE stemwijzer_party_positions (
  party_id     INT UNSIGNED NOT NULL,
  statement_id INT UNSIGNED NOT NULL,
  position     TINYINT NOT NULL,                  -- 1 = eens, 0 = geen mening, -1 = oneens
  explanation  TEXT NULL,                         -- optional: why the party takes this position
  updated_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (party_id, statement_id),
  CONSTRAINT fk_pp_party     FOREIGN KEY (party_id)     REFERENCES stemwijzer_parties(id)    ON DELETE CASCADE,
  CONSTRAINT fk_pp_statement FOREIGN KEY (statement_id) REFERENCES stemwijzer_statements(id) ON DELETE CASCADE,
  CONSTRAINT ck_pp_position  CHECK (position IN (-1, 0, 1))
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Anonymous submissions & statistics
-- No personal or demographic data is stored; only anonymous answers and
-- resulting compass coordinates to calculate aggregated averages and statistics.
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS stemwijzer_submissions (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  x_coordinate DECIMAL(6,3) NOT NULL,
  y_coordinate DECIMAL(6,3) NOT NULL,
  quadrant     VARCHAR(50)  NULL,
  top_party_id INT UNSIGNED NULL,
  created_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_sub_party FOREIGN KEY (top_party_id) REFERENCES stemwijzer_parties(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS stemwijzer_submission_answers (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  submission_id INT UNSIGNED NOT NULL,
  statement_id  INT UNSIGNED NOT NULL,
  answer        TINYINT      NOT NULL,
  CONSTRAINT fk_sub_ans_sub  FOREIGN KEY (submission_id) REFERENCES stemwijzer_submissions(id) ON DELETE CASCADE,
  CONSTRAINT fk_sub_ans_stmt FOREIGN KEY (statement_id)  REFERENCES stemwijzer_statements(id)  ON DELETE CASCADE,
  INDEX idx_sub_ans_stmt (statement_id),
  INDEX idx_sub_ans_sub (submission_id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- View: party coordinates on the political compass (-1 .. +1 per axis).
-- Same formula the app uses for the user's answers.
-- ---------------------------------------------------------------------

CREATE VIEW stemwijzer_v_party_coordinates AS
SELECT
  pp.party_id,
  s.axis_id,
  SUM(pp.position * s.axis_dir * s.weight) / SUM(s.weight) AS coordinate
FROM stemwijzer_party_positions pp
JOIN stemwijzer_statements s ON s.id = pp.statement_id
WHERE s.is_active = 1
GROUP BY pp.party_id, s.axis_id;

-- =====================================================================
-- Seed data
-- =====================================================================

INSERT INTO stemwijzer_roles (id, name) VALUES
  (1, 'super_admin'),
  (2, 'party');

INSERT INTO stemwijzer_axes (id, name, label_min, label_max) VALUES
  (1, 'economic', 'Links',        'Rechts'),
  (2, 'cultural', 'Conservatief', 'Progressief');

INSERT INTO stemwijzer_categories (id, name) VALUES
  (1, 'Wonen'),
  (2, 'Klimaat'),
  (3, 'Pensioenen'),
  (4, 'Immigratie'),
  (5, 'Belastingen'),
  (6, 'Arbeidsmarkt'),
  (7, 'Veiligheid'),
  (8, 'Onderwijs'),
  (9, 'Mobiliteit');

INSERT INTO stemwijzer_parties (id, name, short_name, website, sort_order) VALUES
  (1,  'PVV',              'PVV',    'https://www.pvv.nl/', 1),
  (2,  'GroenLinks-PvdA',  'GL-PvdA', NULL, 2),
  (3,  'VVD',              'VVD',    NULL, 3),
  (4,  'NSC',              'NSC',    NULL, 4),
  (5,  'D66',              'D66',    NULL, 5),
  (6,  'BBB',              'BBB',    NULL, 6),
  (7,  'CDA',              'CDA',    NULL, 7),
  (8,  'SP',               'SP',     NULL, 8),
  (9,  'DENK',             'DENK',   NULL, 9),
  (10, 'Partij v. Dieren', 'PvdD',   NULL, 10),
  (11, 'Forum v. Democratie', 'FvD', NULL, 11),
  (12, 'SGP',              'SGP',    NULL, 12);

-- axis_id: 1 = economic, 2 = cultural
-- axis_dir: direction of "eens". These assignments are a first proposal:
-- review them with the product owner before you rely on the compass.
INSERT INTO stemwijzer_statements (id, category_id, axis_id, axis_dir, text, sort_order) VALUES
  (1,  1, 1, -1, 'De overheid moet meer investeren in betaalbare huurwoningen.', 1),
  (2,  2, 2,  1, 'Nederland moet sneller overstappen op volledig duurzame energie.', 2),
  (3,  3, 1, -1, 'De AOW-leeftijd moet worden verlaagd naar 65 jaar.', 3),
  (4,  4, 2, -1, 'Immigratie naar Nederland moet verder worden beperkt.', 4),
  (5,  5, 1,  1, 'De hypotheekrenteaftrek moet worden afgeschaft.', 5),
  (6,  6, 1, -1, 'Het minimumloon moet worden verhoogd tot €16 per uur.', 6),
  (7,  7, 2, -1, 'Nederland moet meer investeren in defensie en het leger.', 7),
  (8,  8, 1, -1, 'Kinderopvang moet volledig worden vergoed door de overheid.', 8),
  (9,  5, 1, -1, 'Belasting op grote vermogens moet worden verhoogd.', 9),
  (10, 9, 2, -1, 'De maximumsnelheid op snelwegen mag weer 130 km/u worden.', 10);

-- Example positions for PVV (party 1), taken from the design mockup.
-- 1 = eens, 0 = geen mening, -1 = oneens
INSERT INTO stemwijzer_party_positions (party_id, statement_id, position) VALUES
  (1, 1,  1),
  (1, 2, -1),
  (1, 3,  1),
  (1, 4,  1),
  (1, 5, -1),
  (1, 6,  1),
  (1, 7,  1),
  (1, 8,  0),
  (1, 9,  0),
  (1, 10, 1);

-- ---------------------------------------------------------------------
-- Accounts
-- Replace the placeholder hashes before use. Generate a real hash in PHP:
--   echo password_hash('your-password-here', PASSWORD_DEFAULT);
-- ---------------------------------------------------------------------

INSERT INTO stemwijzer_users (role_id, party_id, username, password_hash) VALUES
  (1, NULL, 'superadmin', 'REPLACE_WITH_PASSWORD_HASH'),
  (2, 1,    'pvv',        'REPLACE_WITH_PASSWORD_HASH');
