ALTER TABLE users
ADD COLUMN role VARCHAR(30) NOT NULL DEFAULT 'pelanggan' AFTER password;

UPDATE users
SET role = 'admin'
WHERE email = 'ganti-dengan-email-admin@example.com';
