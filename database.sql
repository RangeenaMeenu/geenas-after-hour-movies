CREATE TABLE bookings (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    booking_reference VARCHAR(20) NOT NULL,
    ticket_token CHAR(48) NOT NULL,
    submission_token CHAR(48) NOT NULL,
    movie_title VARCHAR(150) NOT NULL,
    snacks_json JSON NOT NULL,
    addons_json JSON NOT NULL,
    coupon_applied TINYINT(1) NOT NULL DEFAULT 0,
    coupon_code VARCHAR(80) DEFAULT NULL,
    kiss_total INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_booking_reference (booking_reference),
    UNIQUE KEY uq_ticket_token (ticket_token),
    UNIQUE KEY uq_submission_token (submission_token),
    KEY idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;