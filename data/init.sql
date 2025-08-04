CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  email TEXT NOT NULL UNIQUE,
  password TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS buku (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  judul TEXT NOT NULL,
  penulis TEXT NOT NULL,
  kategori TEXT NOT NULL,
  isi TEXT NOT NULL
);

INSERT INTO buku (judul, penulis, kategori, isi) VALUES
('Statistika Deskriptif', 'Dr. Hana Prasetyo', 'Matematika', 'Buku ini membahas dasar statistika deskriptif...'),
('Etika Profesi', 'F. Nugroho', 'Filsafat', 'Pembahasan etika dalam dunia kerja dan akademik...'),
('Sistem Basis Data', 'L. Siregar', 'Komputer', 'Membahas ERD, SQL, dan normalisasi...'),
('Pengantar Sosiologi', 'Y. Rahmat', 'Sosiologi', 'Buku pengantar studi masyarakat dan perilaku sosial...');

CREATE TABLE IF NOT EXISTS user_favorit_buku (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    buku_id INTEGER NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (buku_id) REFERENCES buku(id) ON DELETE CASCADE
);