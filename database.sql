CREATE TABLE IF NOT EXISTS categories (
  cat_id INT NOT NULL AUTO_INCREMENT,
  cat_title VARCHAR(255) NOT NULL,
  PRIMARY KEY (cat_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS posts (
  post_id INT NOT NULL AUTO_INCREMENT,
  post_category_id INT NOT NULL,
  post_title VARCHAR(255) NOT NULL,
  post_auther VARCHAR(255) NOT NULL,
  post_date DATETIME NOT NULL,
  post_image VARCHAR(255) DEFAULT '',
  post_content LONGTEXT,
  post_tags VARCHAR(255) DEFAULT '',
  post_status VARCHAR(50) NOT NULL DEFAULT 'published',
  PRIMARY KEY (post_id),
  KEY idx_post_category_id (post_category_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categories (cat_title)
SELECT 'General'
WHERE NOT EXISTS (SELECT 1 FROM categories);
