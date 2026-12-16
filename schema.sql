CREATE TABLE users (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    no_hp VARCHAR(255),
    nomor_identitas VARCHAR(255),
    tanggal_lahir DATE,
    jenis_kelamin VARCHAR(20),
    role_pengguna VARCHAR(20) NOT NULL DEFAULT 'Customer',
    status_akun VARCHAR(20) NOT NULL DEFAULT 'Aktif',
    organizer_request_status VARCHAR(20) NOT NULL DEFAULT 'none',
    organizer_reason TEXT,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

CREATE TABLE events (
    id BIGSERIAL PRIMARY KEY,
    organizer_id BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    judul VARCHAR(255) NOT NULL,
    kategori_event VARCHAR(255) NOT NULL DEFAULT 'Konser Musik',
    deskripsi TEXT NOT NULL,
    venue VARCHAR(255) NOT NULL,
    tanggal_event DATE NOT NULL,
    waktu_mulai VARCHAR(255),
    banner VARCHAR(255),
    status_event VARCHAR(30) NOT NULL DEFAULT 'Menunggu Moderasi',
    catatan_moderasi TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

CREATE TABLE ticket_categories (
    id BIGSERIAL PRIMARY KEY,
    event_id BIGINT NOT NULL REFERENCES events(id) ON DELETE CASCADE,
    nama_kategori VARCHAR(255) NOT NULL,
    harga BIGINT NOT NULL,
    deskripsi_benefit TEXT,
    kuota INTEGER NOT NULL,
    terjual INTEGER NOT NULL DEFAULT 0,
    status_kategori VARCHAR(20) NOT NULL DEFAULT 'Tersedia',
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

CREATE TABLE promos (
    id BIGSERIAL PRIMARY KEY,
    kode VARCHAR(255) NOT NULL UNIQUE,
    deskripsi VARCHAR(255) NOT NULL,
    tipe_diskon VARCHAR(20) NOT NULL DEFAULT 'persen',
    nilai_diskon INTEGER NOT NULL,
    kuota INTEGER NOT NULL DEFAULT 100,
    terpakai INTEGER NOT NULL DEFAULT 0,
    berlaku_sampai DATE,
    aktif BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

CREATE TABLE orders (
    id BIGSERIAL PRIMARY KEY,
    order_number VARCHAR(255) NOT NULL UNIQUE,
    user_id BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    event_id BIGINT NOT NULL REFERENCES events(id) ON DELETE CASCADE,
    ticket_category_id BIGINT NOT NULL REFERENCES ticket_categories(id) ON DELETE CASCADE,
    nama_pemesan VARCHAR(255) NOT NULL,
    email_pemesan VARCHAR(255) NOT NULL,
    no_hp_pemesan VARCHAR(255) NOT NULL,
    nomor_identitas VARCHAR(255) NOT NULL,
    tanggal_lahir DATE,
    jenis_kelamin VARCHAR(20),
    quantity INTEGER NOT NULL,
    kode_promo VARCHAR(255),
    diskon BIGINT NOT NULL DEFAULT 0,
    total_harga BIGINT NOT NULL,
    metode_pembayaran VARCHAR(50) NOT NULL DEFAULT 'Transfer Bank',
    status_pembayaran VARCHAR(30) NOT NULL DEFAULT 'Belum Bayar',
    refund_method VARCHAR(100),
    refund_account VARCHAR(150),
    refund_reason TEXT,
    refund_requested_at TIMESTAMP,
    refund_processed_at TIMESTAMP,
    payment_note VARCHAR(255),
    payment_submitted_at TIMESTAMP,
    paid_at TIMESTAMP,
    expires_at TIMESTAMP,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

CREATE TABLE tickets (
    id BIGSERIAL PRIMARY KEY,
    order_id BIGINT NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
    kode_tiket VARCHAR(255) NOT NULL UNIQUE,
    status_tiket VARCHAR(30) NOT NULL DEFAULT 'Aktif',
    validated_at TIMESTAMP,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
