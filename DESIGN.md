# DESIGN.md

> **Direction and Identity Specification**  
> Kontrak desain untuk portfolio pribadi dan mini-CMS **Raffa Nur Musyaffa** (`SMKN 1 Depok`, Software Engineering). Dokumen ini menjadi acuan palet, tipografi, surface, dan dial antislop untuk seluruh halaman publik dan panel admin.

---

## 1. Identity & Purpose

- **Product Name:** Raffa Nur Musyaffa Portfolio & Scholarship Dossier
- **One-Line Value Proposition:** Menampilkan rekam jejak proyek backend/web, tulisan teknis, dan pengalaman kepemimpinan pelajar Raffa Nur Musyaffa secara ringkas, cepat, dan dapat diverifikasi.
- **Target Audience:** Tim seleksi beasiswa, perekrut teknis/engineering, dosen/mentor, dan pengunjung publik.
- **Brand Personality:** *Technical, Grounded, Structured*

---

## 2. Visual Theme & Surface

- **Theme Mode:** Dark Mode default dengan Working Light Mode Toggle (`[data-theme="light"]`) di homepage; Dark Mode terfokus di Blog, Guestbook, dan Admin Portal.
  - *Rationale:* Pengunjung teknis dan peninjau proyek sering membaca di kondisi cahaya rendah, sementara toggle light mode memberi fleksibilitas baca di siang hari.
- **Visual Motif:** Editorial technical dossier dengan kartu datar terstruktur, hairline border `1px`, dan tipografi monospace untuk metadata teknis.
- **Surface Treatment:** Flat matte surfaces dengan `1px solid` border. `backdrop-filter` dibatasi maksimal 2 elemen per layar (navigasi/header + backdrop modal). Hindari multi-stop AI gradient (`#667eea -> #764ba2`, `#ec4899`) sebagai dekorasi generik.

---

## 3. Color Palette

> Seluruh pasangan warna teks dan latar belakang wajib memenuhi WCAG AA (`>= 4.5:1` teks normal, `>= 3.0:1` teks besar/UI) dan diverifikasi via `contrast-check.py`.

### Dark Mode (Public App & Admin Portal: `#09090b` / `#18181b`, Homepage: `#0f172a` / `#1e293b`)
- **Background (Canvas):** `#09090b` (Blog/Guestbook/Login) | `#0f172a` (Homepage/Admin)
- **Surface / Card:** `#18181b` (Blog/Guestbook/Login) | `#1e293b` (Homepage/Admin)
- **Primary Text:** `#fafafa` / `#ffffff` (`17.85:1` – `19.06:1` PASS)
- **Secondary / Muted Text:** `#a1a1aa` (`6.91:1` – `7.76:1` PASS) | `#94a3b8` (`5.71:1` – `6.96:1` PASS)
- **Accent (Indigo — 1 aksen terkalibrasi):**
  - **Accent Fill (Buttons / Badges with `#ffffff` text):** `#4f46e5` (`6.29:1` PASS)
  - **Accent Text / Links on Dark Surface:** `#818cf8` (`4.90:1` on `#1e293b`, `5.98:1` on `#0f172a` PASS)

### Light Mode (Homepage `[data-theme="light"]`)
- **Background (Canvas):** `#f3f6ff`
- **Surface / Card:** `#ffffff`
- **Primary Text:** `#172554` (`13.60:1` PASS)
- **Muted Text:** `#52627a` (`5.74:1` – `6.20:1` PASS)
- **Accent Text & Fill:** `#4f46e5` (`5.82:1` on `#f3f6ff`, `6.29:1` with `#ffffff` PASS)

---

## 4. Typography Hierarchy

- **Display / Heading Font:** `Inter` / `Poppins` (fallback `system-ui, -apple-system, sans-serif`)
- **Body Font:** `Inter` / `system-ui, -apple-system, sans-serif`
- **Code / Metadata Monospace:** `JetBrains Mono` / `Fira Code` / `Consolas`
- **Type Scale:**
  - Hero Display: `clamp(2.25rem, 5vw, 3.5rem)`
  - Section Title: `clamp(1.5rem, 3vw, 2.25rem)`
  - Card Title: `1.125rem` – `1.25rem`
  - Body Text: `1rem` (16px), `line-height: 1.6`
  - Small / Caption: `0.875rem` (14px)

---

## 5. Antislop Dials (R-37)

- **ENERGY:** `2` *(Confident, balanced contrast without decorative clutter)*
- **RHYTHM:** `2` *(Structured layout variations across sections, clean modular grids)*
- **MOTION:** `2` *(Functional 150ms–200ms micro-transitions; zero endless decorative loops; respect `prefers-reduced-motion`)*

---

## 6. Layout & Sizing Rules

- **Container Max-Width:** `1200px` (Homepage & Public Pages)
- **Viewport Sizing:** Gunakan `100dvh` dengan fallback `100vh` agar aman di address bar mobile (iOS Safari / Android Chrome).
- **Border Radii:**
  - Buttons / Inputs: `6px` – `10px`
  - Cards / Modals: `8px` – `12px`
- **Elevation:** Flat dengan `1px solid` border secara default; `box-shadow` hanya untuk modal/overlay mengambang (R-12).
- **Focus Ring (R-32):** Dilarang `outline: none` tanpa pengganti `:focus-visible` yang kontras (`outline: 2px solid` + `outline-offset: 2px`).

---

## 7. Voice & Copywriting Directives

- **Tone:** Lugas, teknis, terukur. Setiap klaim atau angka wajib berasal dari fakta proyek/organisasi yang nyata (C-5, R-36).
- **Hard Bans:** Nol em-dash (`—`) di UI/copy (R-02), nol buzzword kosong (*passionate, seamless, elevate, unlock, game-changer*) (R-16).
