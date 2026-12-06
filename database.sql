
-- Users table: stores registered users and their account information

CREATE TABLE `users` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `username` varchar(50) NOT NULL,
    `email` varchar(100) NOT NULL,
    `password` varchar(255) NOT NULL,
    `created_at` timestamp NULL DEFAULT current_timestamp(),

    PRIMARY KEY (`id`),
    UNIQUE KEY `username` (`username`),
    UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Topics table: stores topics created by registered users

CREATE TABLE `topics` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `user_id` int(11) NOT NULL,
    `category` varchar(100) NOT NULL,
    `post_type` varchar(50) NOT NULL,
    `title` varchar(255) NOT NULL,
    `body` text NOT NULL,
    `created_at` timestamp NULL DEFAULT current_timestamp(),

    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`),

    CONSTRAINT `topics_ibfk_1`
        FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Comments table: stores comments and replies under topics

CREATE TABLE `comments` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `user_id` int(11) NOT NULL,
    `topic_id` int(11) NOT NULL,
    `parent_id` int(11) DEFAULT NULL,
    `content` text NOT NULL,
    `created_at` timestamp NULL DEFAULT current_timestamp(),

    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`),
    KEY `topic_id` (`topic_id`),
    KEY `parent_id` (`parent_id`),

    CONSTRAINT `comments_ibfk_1`
        FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`)
        ON DELETE CASCADE,

    CONSTRAINT `comments_ibfk_2`
        FOREIGN KEY (`topic_id`)
        REFERENCES `topics` (`id`)
        ON DELETE CASCADE,

    CONSTRAINT `comments_ibfk_3`
        FOREIGN KEY (`parent_id`)
        REFERENCES `comments` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
