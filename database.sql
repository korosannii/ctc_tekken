CREATE DATABASE ctc_tekken;
USE ctc_tekken;

CREATE TABLE anggota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(40) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE leaderboard (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username_game VARCHAR(40) NOT NULL,
    karakter VARCHAR(40) NOT NULL,
    menang INT NOT NULL DEFAULT 0,
    kalah INT NOT NULL DEFAULT 0,
    poin INT NOT NULL DEFAULT 0
);

INSERT INTO leaderboard (username_game, karakter, menang, kalah, poin) VALUES
('ctc_player01', 'Jin', 12, 3, 1200),
('ctc_player02', 'King', 10, 4, 1050),
('ctc_player03', 'Kazuya', 8, 5, 880),
('ctc_player04', 'Asuka', 6, 6, 700),
('ctc_player05', 'Hwoarang', 4, 8, 520);
