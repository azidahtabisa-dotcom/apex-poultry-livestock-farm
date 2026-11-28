-- Reference copy of the custom tables (the plugin creates them automatically on activation).
-- Replace "wp_" with your own table prefix if it is different.
CREATE TABLE wp_apex_categories (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  name varchar(120) NOT NULL,
  slug varchar(140) NOT NULL,
  kind varchar(20) NOT NULL DEFAULT 'other',
  description text NULL,
  created_at datetime NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE wp_apex_items (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  category_id bigint(20) unsigned NOT NULL,
  title varchar(200) NOT NULL,
  item_type varchar(20) NOT NULL DEFAULT 'product',
  description text NULL,
  price decimal(12,2) NULL,
  price_note varchar(120) NULL,
  image_url varchar(500) NULL,
  availability varchar(20) NOT NULL DEFAULT 'available',
  is_featured tinyint(1) NOT NULL DEFAULT 0,
  is_published tinyint(1) NOT NULL DEFAULT 1,
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY (id),
  KEY category_id (category_id),
  KEY is_published (is_published),
  CONSTRAINT fk_apex_items_cat FOREIGN KEY (category_id) REFERENCES wp_apex_categories (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE wp_apex_enquiries (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  item_id bigint(20) unsigned NULL,
  name varchar(120) NOT NULL,
  email varchar(150) NOT NULL,
  phone varchar(40) NULL,
  quantity int(10) unsigned NULL,
  message text NOT NULL,
  status varchar(20) NOT NULL DEFAULT 'new',
  email_sent tinyint(1) NOT NULL DEFAULT 0,
  ip_hash char(64) NULL,
  created_at datetime NOT NULL,
  PRIMARY KEY (id),
  KEY item_id (item_id),
  KEY status (status),
  CONSTRAINT fk_apex_enq_item FOREIGN KEY (item_id) REFERENCES wp_apex_items (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Example JOIN used by the admin Enquiries screen:
SELECT e.*, i.title AS item_title, c.name AS category_name
FROM wp_apex_enquiries e
LEFT JOIN wp_apex_items i ON i.id = e.item_id
LEFT JOIN wp_apex_categories c ON c.id = i.category_id
ORDER BY e.created_at DESC;
