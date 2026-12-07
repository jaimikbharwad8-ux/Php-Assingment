CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  name VARCHAR(80) NOT NULL,
  pass_hash VARCHAR(255) NOT NULL,
  role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE batches (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product VARCHAR(120) NOT NULL,
  points INT NOT NULL,
  qty INT NOT NULL,
  expires_on DATE NULL,
  status ENUM('active','voided') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE codes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  batch_id INT NOT NULL,
  code_hash CHAR(64) NOT NULL UNIQUE,      -- HMAC-SHA256; plain code is never stored
  redeemed_by INT NULL,
  redeemed_at DATETIME NULL,
  FOREIGN KEY (batch_id) REFERENCES batches(id),
  FOREIGN KEY (redeemed_by) REFERENCES users(id)
);
CREATE TABLE points_ledger (               -- balance = SUM(delta)
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  delta INT NOT NULL,
  reason VARCHAR(160) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  INDEX (user_id)
);
CREATE TABLE rewards (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  cost INT NOT NULL,
  stock INT NOT NULL,
  active TINYINT(1) NOT NULL DEFAULT 1
);
CREATE TABLE claims (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  reward_id INT NOT NULL,
  cost INT NOT NULL,
  status ENUM('pending','fulfilled','cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (reward_id) REFERENCES rewards(id)
);
CREATE TABLE attempts (                    -- every code try: lockout + fraud monitoring
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  ip VARCHAR(45) NOT NULL,
  success TINYINT(1) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (user_id, created_at)
);
CREATE TABLE audit_log (
  id INT AUTO_INCREMENT PRIMARY KEY,
  admin_id INT NOT NULL,
  action VARCHAR(200) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
