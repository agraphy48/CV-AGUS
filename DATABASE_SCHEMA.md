# Skema Database — CV Agus Setiawan (PORTFOLIO)

Sistem portofolio akademik dosen. Database: **MySQL** (lokal) / **PostgreSQL** (production/Render).
Terdiri dari **10 tabel data** + **2 tabel sistem** (users, personal_access_tokens).

---

## Diagram Relasi

```
                     ┌──────────────┐
                     │    users     │   ← akun login admin (role: admin/editor)
                     └──────────────┘
                              │ (autentikasi Sanctum)
                     ┌──────────────────────┐
                     │ personal_access_tokens│
                     └──────────────────────┘

┌───────────────────────────────────────────────────────────────────────────┐
│  Tabel data (independen, tanpa foreign key antar tabel)                   │
│                                                                           │
│  profiles  •  courses  •  publications  •  book_hkis  •  pkm_projects    │
│  certifications  •  awards  •  organizations  •  work_experiences  •      │
│  projects                                                                 │
└───────────────────────────────────────────────────────────────────────────┘
```

> **Catatan arsitektur:** Setiap tabel data berdiri sendiri (tidak ada foreign key antar tabel).
> Ini karena semua konten website dikelola satu-per-satu dan disatukan di sisi API
> (`GET /api/portfolio`) menjadi satu objek JSON.

---

## 1. `users` — Akun Admin

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK auto | |
| name | string(255) | Nama lengkap |
| email | string(255) UNIQUE | Email login |
| email_verified_at | timestamp NULL | |
| password | string(255) | Hash bcrypt |
| role | string(255) default `user` | `admin` / `editor` |
| remember_token | string(100) NULL | |
| created_at / updated_at | timestamps | |

## 2. `personal_access_tokens` — Token API (Sanctum)

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| tokenable_type / tokenable_id | morphs | Pemilik token (users) |
| name | string(255) | Nama token |
| token | string(64) UNIQUE | Hash token |
| abilities | text NULL | |
| last_used_at / expires_at | timestamp NULL | |
| created_at / updated_at | timestamps | |

---

## 3. `profiles` — Profil Dosen (1 record)

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| name | string(255) | Agus Setiawan |
| degree | string(255) | M.Kom. |
| title | string(255) | Jabatan akademik |
| institution | string(255) | POLSRI |
| department | string(255) | Jurusan |
| study_program | string(255) | Program studi |
| nidn | string(255) | |
| nip | string(255) | |
| functional_rank | string(255) | Lektor, dll |
| kum_points | integer default 0 | |
| employment_status | string(255) | PNS, dll |
| email | string(255) | |
| office_location | text | |
| bio | text | |
| scholar_stats | json NULL | (legacy) |
| profiles | json NULL | (legacy) |
| avatar_url | **text** NULL | Foto profil (diubah ke text) |
| hero_image_url | **text** NULL | Foto utama |
| status_badge | string(255) NULL | |
| academic_year | string(255) NULL | |
| **citations** | integer default 0 | *(migrasi 010)* |
| **h_index** | integer default 0 | *(migrasi 010)* |
| **i10_index** | integer default 0 | *(migrasi 010)* |
| **sinta_score_3yr** | decimal(8,2) NULL | *(migrasi 010)* |
| **sinta_score_overall** | decimal(8,2) NULL | *(migrasi 010)* |
| **google_scholar** | string(255) NULL | *(migrasi 011)* |
| **sinta** | string(255) NULL | *(migrasi 011)* |
| **scopus** | string(255) NULL | *(migrasi 011)* |
| **orcid** | string(255) NULL | *(migrasi 011)* |
| **research_gate** | string(255) NULL | *(migrasi 011)* |
| created_at / updated_at | timestamps | |

## 4. `courses` — Mata Kuliah

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| code | string(255) | Kode MK |
| title | string(255) | |
| english_title | string(255) | |
| semester | integer | |
| sks | integer | |
| category | enum `Teori` / `Praktikum` / `Teori & Praktikum` | |
| program | string(255) | |
| description | text | |
| prerequisites | string(255) NULL | |
| learning_outcomes | json | Array |
| syllabus | json | Array of weeks |
| recommended_textbooks | json | Array |
| materials_url | string(255) NULL | |
| icon_name | string(255) | |
| created_at / updated_at | timestamps | |

## 5. `publications` — Publikasi Ilmiah

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| title | string(255) | |
| authors | json | Array penulis |
| year | integer | |
| journal_or_conference | string(255) | |
| publisher | string(255) NULL | |
| type | enum `Jurnal` / `Prosiding` / `Buku` / `HKI` | |
| indexation | string(255) | Scopus/SINTA/dll |
| doi | string(255) NULL | |
| url | string(255) NULL | |
| citation_count | integer default 0 | *(di-update otomatis dari Google Scholar)* |
| abstract | text | |
| keywords | json | Array |
| pdf_url | string(255) NULL | |
| bibtex | text NULL | |
| created_at / updated_at | timestamps | |

## 6. `book_hkis` — Buku & HKI

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| type | enum `Buku Ajar` / `Buku Referensi` / `Hak Cipta HKI` / `Paten` | |
| title | string(255) | |
| year | integer | |
| registration_number | string(255) NULL | ISBN / nomor HKI |
| publisher_or_agency | string(255) | |
| description | text | |
| link | string(255) NULL | |
| created_at / updated_at | timestamps | |

## 7. `pkm_projects` — Pengabdian Masyarakat

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| title | string(255) | |
| year | integer | |
| location | string(255) | |
| target_community | string(255) | |
| partner | string(255) | |
| description | text | |
| outcomes | json | Array |
| image_url | string(255) NULL | |
| gallery_urls | json NULL | |
| funding_source | string(255) NULL | |
| created_at / updated_at | timestamps | |

## 8. `certifications` — Sertifikasi

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| title | string(255) | |
| issuer | string(255) | |
| year | integer | |
| valid_until | string(255) NULL | |
| certificate_no | string(255) NULL | |
| type | enum `Profesi` / `Pendidik` / `Teknis` | |
| icon | string(255) | |
| created_at / updated_at | timestamps | |

## 9. `awards` — Penghargaan

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| title | string(255) | |
| event | string(255) | |
| issuer | string(255) | |
| year | integer | |
| category | string(255) | |
| created_at / updated_at | timestamps | |

## 10. `organizations` — Organisasi

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| role | string(255) | |
| organization_name | string(255) | |
| period | string(255) | |
| level | enum `Nasional` / `Internasional` / `Institusi` | |
| created_at / updated_at | timestamps | |

## 11. `work_experiences` — Pengalaman Profesional

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| position | string(255) | Jabatan |
| company | string(255) | |
| location | string(255) NULL | |
| start_date | string(255) | Tahun mulai |
| end_date | string(255) NULL | Tahun selesai |
| is_current | boolean default false | Masih bekerja |
| type | string(255) NULL | Profesional/Pendidikan/dll |
| description | text NULL | |
| achievements | json NULL | Array pencapaian |
| icon | string(255) NULL | |
| created_at / updated_at | timestamps | |

## 12. `projects` — Proyek yang Dikerjakan

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| title | string(255) | |
| client | string(255) NULL | |
| year | string(255) NULL | |
| category | string(255) NULL | |
| status | string(255) default `Selesai` | |
| description | text NULL | |
| tech_stack | json NULL | Array teknologi |
| image_url | string(255) NULL | |
| link | string(255) NULL | |
| sort_order | integer default 0 | Urutan tampil |
| created_at / updated_at | timestamps | |

---

## Ringkasan

| # | Tabel | Fungsi |
|---|-------|--------|
| 1 | users | Akun admin (auth) |
| 2 | personal_access_tokens | Token API Sanctum |
| 3 | profiles | Profil dosen + statistik scholar + sosial media |
| 4 | courses | Mata kuliah pengampu |
| 5 | publications | Publikasi ilmiah (sinkron Google Scholar) |
| 6 | book_hkis | Buku & HKI |
| 7 | pkm_projects | Pengabdian masyarakat |
| 8 | certifications | Sertifikasi |
| 9 | awards | Penghargaan |
| 10 | organizations | Organisasi |
| 11 | work_experiences | Pengalaman profesional |
| 12 | projects | Proyek yang dikerjakan |

**API:** `GET /api/portfolio` menggabungkan semua tabel data menjadi satu objek JSON untuk frontend React.
