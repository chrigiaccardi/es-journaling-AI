CREATE TABLE IF NOT EXISTS diari(
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    utente_id INT UNSIGNED NOT NULL,
    testo TEXT NOT NULL,
    data DATE NOT NULL,
    INDEX (utente_id, data)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS riassunti (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    utente_id INT UNSIGNED NOT NULL,
    periodo_inizio DATE NOT NULL,
    periodo_fine DATE NOT NULL,
    testo TEXT NOT NULL,
    creato_il TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (utente_id, periodo_inizio, periodo_fine)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;