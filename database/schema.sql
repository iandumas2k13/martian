-- Run once in an empty database. The application creates the records.
CREATE TABLE base (
    base_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    base_name VARCHAR(150) NOT NULL,
    founded DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE martian (
    martian_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    base_id INT UNSIGNED NOT NULL,
    -- The existing form submits 0 when no supervisor is selected.
    super_id INT UNSIGNED DEFAULT NULL,
    FOREIGN KEY (base_id) REFERENCES base (base_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE visitor (
    visitor_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    host_id INT UNSIGNED DEFAULT NULL,
    FOREIGN KEY (host_id) REFERENCES martian (martian_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
