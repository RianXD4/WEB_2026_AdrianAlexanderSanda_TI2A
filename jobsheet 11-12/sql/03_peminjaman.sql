-- Jobsheet 12: tabel peminjaman, menghubungkan buku, anggota, dan users
-- Jalankan: psql -d simpus_mini -f sql/03_peminjaman.sql
CREATE TABLE IF NOT EXISTS peminjaman (
    id SERIAL PRIMARY KEY,
    buku_id INTEGER NOT NULL REFERENCES buku(id),
    anggota_id INTEGER NOT NULL REFERENCES anggota(id),
    tanggal_pinjam DATE NOT NULL DEFAULT CURRENT_DATE,
    tanggal_kembali DATE,
    status VARCHAR(20) NOT NULL DEFAULT 'dipinjam'
);

-- Index untuk mempercepat pencarian transaksi aktif dan riwayat per anggota.
CREATE INDEX IF NOT EXISTS idx_peminjaman_status ON peminjaman (status);
CREATE INDEX IF NOT EXISTS idx_peminjaman_anggota ON peminjaman (anggota_id);
CREATE INDEX IF NOT EXISTS idx_peminjaman_buku ON peminjaman (buku_id);
