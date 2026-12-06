CREATE DATABASE IF NOT EXISTS joymaker_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE joymaker_db;

SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    email_verified_at TIMESTAMP NULL DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    role VARCHAR(30) NULL,
    phone VARCHAR(20) NULL,
    address VARCHAR(500) NULL,
    district VARCHAR(100) NULL,
    city VARCHAR(100) NULL,
    province VARCHAR(100) NULL,
    postal_code VARCHAR(10) NULL,
    PRIMARY KEY (id),
    UNIQUE KEY users_email_unique (email),
    KEY users_role_index (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS password_reset_tokens (
    email VARCHAR(255) NOT NULL,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sessions (
    id VARCHAR(255) NOT NULL,
    user_id BIGINT UNSIGNED NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    payload LONGTEXT NOT NULL,
    last_activity INT NOT NULL,
    PRIMARY KEY (id),
    KEY sessions_user_id_index (user_id),
    KEY sessions_last_activity_index (last_activity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cache (
    `key` VARCHAR(255) NOT NULL,
    value MEDIUMTEXT NOT NULL,
    expiration BIGINT NOT NULL,
    PRIMARY KEY (`key`),
    KEY cache_expiration_index (expiration)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cache_locks (
    `key` VARCHAR(255) NOT NULL,
    owner VARCHAR(255) NOT NULL,
    expiration BIGINT NOT NULL,
    PRIMARY KEY (`key`),
    KEY cache_locks_expiration_index (expiration)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS jobs (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    queue VARCHAR(255) NOT NULL,
    payload LONGTEXT NOT NULL,
    attempts SMALLINT UNSIGNED NOT NULL,
    reserved_at INT UNSIGNED NULL,
    available_at INT UNSIGNED NOT NULL,
    created_at INT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    KEY jobs_queue_index (queue)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS job_batches (
    id VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    total_jobs INT NOT NULL,
    pending_jobs INT NOT NULL,
    failed_jobs INT NOT NULL,
    failed_job_ids LONGTEXT NOT NULL,
    options MEDIUMTEXT NULL,
    cancelled_at INT NULL,
    created_at INT NOT NULL,
    finished_at INT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS failed_jobs (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    uuid VARCHAR(255) NOT NULL,
    connection VARCHAR(255) NOT NULL,
    queue VARCHAR(255) NOT NULL,
    payload LONGTEXT NOT NULL,
    exception LONGTEXT NOT NULL,
    failed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY failed_jobs_uuid_unique (uuid),
    KEY failed_jobs_connection_queue_failed_at_index (connection, queue, failed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS penjual (
    penjual_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama_toko VARCHAR(200) NOT NULL,
    nama_penjual VARCHAR(200) NOT NULL,
    noHp VARCHAR(20) NOT NULL,
    alamat VARCHAR(300) NOT NULL,
    domisili VARCHAR(100) NOT NULL,
    tanggal_bergabung DATE NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    user_id BIGINT UNSIGNED NULL,
    PRIMARY KEY (penjual_id),
    UNIQUE KEY penjual_user_id_unique (user_id),
    CONSTRAINT penjual_user_id_foreign FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS produk (
    produk_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    warna VARCHAR(20) NOT NULL,
    ukuran VARCHAR(10) NOT NULL,
    stok INT NOT NULL,
    min_stok INT NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    harga_modal INT NOT NULL DEFAULT 0,
    harga_jual INT NOT NULL DEFAULT 0,
    pabrik_user_id BIGINT UNSIGNED NULL,
    deskripsi TEXT NULL,
    jenis_bahan VARCHAR(120) NULL,
    gambar VARCHAR(255) NULL,
    PRIMARY KEY (produk_id),
    KEY produk_pabrik_user_id_foreign (pabrik_user_id),
    CONSTRAINT produk_pabrik_user_id_foreign FOREIGN KEY (pabrik_user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pesanan (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    pesanan_id VARCHAR(255) NOT NULL,
    penjual_id INT UNSIGNED NOT NULL,
    jenis_pesanan ENUM('ambil_stok', 'request_produksi') NOT NULL,
    status ENUM('pending', 'diproses', 'dikirim', 'selesai') NOT NULL DEFAULT 'pending',
    catatan TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY pesanan_pesanan_id_unique (pesanan_id),
    KEY pesanan_penjual_id_foreign (penjual_id),
    CONSTRAINT pesanan_penjual_id_foreign FOREIGN KEY (penjual_id) REFERENCES penjual (penjual_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS produk_variasi (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    produk_id INT UNSIGNED NOT NULL,
    warna VARCHAR(60) NOT NULL,
    warna_hex VARCHAR(12) NOT NULL DEFAULT '#000000',
    ukuran VARCHAR(15) NOT NULL,
    stok INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY produk_variasi_produk_warna_ukuran_unique (produk_id, warna, ukuran),
    CONSTRAINT produk_variasi_produk_id_foreign FOREIGN KEY (produk_id) REFERENCES produk (produk_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pesanan_items (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    pesanan_id VARCHAR(255) NOT NULL,
    produk_id INT UNSIGNED NOT NULL,
    jumlah INT NOT NULL,
    harga_modal_saat_transaksi INT NOT NULL,
    harga_jual_saat_transaksi INT NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    variasi_id BIGINT UNSIGNED NULL,
    warna_saat_transaksi VARCHAR(60) NULL,
    ukuran_saat_transaksi VARCHAR(15) NULL,
    PRIMARY KEY (id),
    KEY pesanan_items_pesanan_id_foreign (pesanan_id),
    KEY pesanan_items_produk_id_foreign (produk_id),
    KEY pesanan_items_variasi_id_foreign (variasi_id),
    CONSTRAINT pesanan_items_pesanan_id_foreign FOREIGN KEY (pesanan_id) REFERENCES pesanan (pesanan_id) ON DELETE CASCADE,
    CONSTRAINT pesanan_items_produk_id_foreign FOREIGN KEY (produk_id) REFERENCES produk (produk_id) ON DELETE CASCADE,
    CONSTRAINT pesanan_items_variasi_id_foreign FOREIGN KEY (variasi_id) REFERENCES produk_variasi (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS produk_toko (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    penjual_user_id BIGINT UNSIGNED NOT NULL,
    produk_id INT UNSIGNED NOT NULL,
    harga_jual INT UNSIGNED NOT NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY produk_toko_penjual_user_id_produk_id_unique (penjual_user_id, produk_id),
    KEY produk_toko_produk_id_foreign (produk_id),
    CONSTRAINT produk_toko_penjual_user_id_foreign FOREIGN KEY (penjual_user_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT produk_toko_produk_id_foreign FOREIGN KEY (produk_id) REFERENCES produk (produk_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS stok_penjual (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    penjual_user_id BIGINT UNSIGNED NOT NULL,
    variasi_id BIGINT UNSIGNED NOT NULL,
    stok INT UNSIGNED NOT NULL DEFAULT 0,
    harga_modal INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY stok_penjual_penjual_user_id_variasi_id_unique (penjual_user_id, variasi_id),
    KEY stok_penjual_variasi_id_foreign (variasi_id),
    CONSTRAINT stok_penjual_penjual_user_id_foreign FOREIGN KEY (penjual_user_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT stok_penjual_variasi_id_foreign FOREIGN KEY (variasi_id) REFERENCES produk_variasi (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pesanan_pelanggan (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nomor_pesanan VARCHAR(255) NOT NULL,
    pelanggan_user_id BIGINT UNSIGNED NOT NULL,
    penjual_user_id BIGINT UNSIGNED NOT NULL,
    nama_penerima VARCHAR(255) NOT NULL,
    telepon_penerima VARCHAR(30) NOT NULL,
    alamat_pengiriman TEXT NOT NULL,
    metode_pembayaran VARCHAR(30) NOT NULL DEFAULT 'cod',
    status VARCHAR(30) NOT NULL DEFAULT 'pending',
    total_harga BIGINT UNSIGNED NOT NULL DEFAULT 0,
    catatan TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY pesanan_pelanggan_nomor_pesanan_unique (nomor_pesanan),
    KEY pesanan_pelanggan_pelanggan_user_id_created_at_index (pelanggan_user_id, created_at),
    KEY pesanan_pelanggan_penjual_user_id_status_index (penjual_user_id, status),
    CONSTRAINT pesanan_pelanggan_pelanggan_user_id_foreign FOREIGN KEY (pelanggan_user_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT pesanan_pelanggan_penjual_user_id_foreign FOREIGN KEY (penjual_user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pesanan_pelanggan_items (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    pesanan_pelanggan_id BIGINT UNSIGNED NOT NULL,
    produk_id INT UNSIGNED NOT NULL,
    variasi_id BIGINT UNSIGNED NULL,
    nama_produk_saat_transaksi VARCHAR(255) NOT NULL,
    warna_saat_transaksi VARCHAR(60) NOT NULL,
    ukuran_saat_transaksi VARCHAR(15) NOT NULL,
    jumlah INT UNSIGNED NOT NULL,
    harga_jual_saat_transaksi BIGINT UNSIGNED NOT NULL,
    harga_modal_saat_transaksi BIGINT UNSIGNED NOT NULL,
    subtotal BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    KEY pesanan_pelanggan_items_produk_id_foreign (produk_id),
    KEY pesanan_pelanggan_items_variasi_id_foreign (variasi_id),
    CONSTRAINT pesanan_pelanggan_items_pesanan_pelanggan_id_foreign FOREIGN KEY (pesanan_pelanggan_id) REFERENCES pesanan_pelanggan (id) ON DELETE CASCADE,
    CONSTRAINT pesanan_pelanggan_items_produk_id_foreign FOREIGN KEY (produk_id) REFERENCES produk (produk_id) ON DELETE RESTRICT,
    CONSTRAINT pesanan_pelanggan_items_variasi_id_foreign FOREIGN KEY (variasi_id) REFERENCES produk_variasi (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS migrations (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    migration VARCHAR(255) NOT NULL,
    batch INT NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY migrations_migration_unique (migration)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO migrations (migration, batch) VALUES
('0001_01_01_000000_create_users_table', 1),
('0001_01_01_000001_create_cache_table', 1),
('0001_01_01_000002_create_jobs_table', 1),
('2026_11_16_000001_add_role_to_users_table', 1),
('2026_11_16_131902_add_customer_address_to_users_table', 1),
('2026_11_24_024205_create_penjual_table', 1),
('2026_11_24_034636_create_produk_table', 1),
('2026_11_30_050441_add_harga_to_produk_table', 1),
('2026_11_30_050706_create_orders_table', 1),
('2026_11_30_051126_create_orders_items_table', 1),
('2026_12_06_000001_extend_catalogue_for_variants', 1),
('2026_12_06_000002_create_customer_sales_tables', 1);

SET FOREIGN_KEY_CHECKS = 1;
