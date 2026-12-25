---
name: "Nusantara Academic Editorial"
description: "Sistem desain akademik modern, kredibel, dan ramah pendidik untuk portal web Universitas Pendidikan Nusantara."
---

## Overview

Nusantara Academic Editorial mengusung tema **Akademik Modern, Kredibel, dan Ramah Pendidik (Clean Educational Editorial)**. Desain ini memadukan ketegasan institusi pendidikan tinggi melalui warna biru navy akademik, kehangatan aksen emas edukatif, serta ruang putih yang lega untuk keterbacaan optimal bagi dosen, mahasiswa, calon mahasiswa, dan tenaga kependidikan.

Pendekatan visual mengutamakan hierarki tipografi yang jernih, pemisahan konten berbasis whitespace sebelum garis batas, serta tata letak terstruktur pada desktop (1366px) dan mobile (360px).

## Colors

Palet warna dibangun di atas Navy Akademik sebagai jangkar otoritas institusi, Emas Edukatif sebagai aksen pencapaian dan ajakan bertindak utama, serta permukaan putih bersih dan slate-50 untuk kenyamanan membaca materi akademik.

- **Primary (`#0F2A4A`)**: Warna utama institusi untuk header, footer, tombol utama sekunder, dan penekanan struktural.
- **Secondary (`#1D4E89`)**: Warna hover untuk elemen primer dan tautan interaktif.
- **Accent (`#D97706`)**: Aksen emas edukatif untuk tombol CTA utama dan penanda prestasi, dipadukan dengan teks gelap (`#0F172A`) agar kontras tetap tinggi, serta latar lembut `#FEF3C7` untuk lencana.
- **Surface (`#FFFFFF` & `#F8FAFC`)**: Latar utama bersih dengan pemisahan seksi yang halus melalui `#F8FAFC` dan garis tepi `#E2E8F0`.
- **Status & Format Badges**: Kode warna khusus untuk status publikasi (`Published`, `Draft`) dan jenis berkas perangkat ajar (`PDF`, `DOCX`, `PPTX`).

```yaml
colors:
  primary: "#0F2A4A"
  on-primary: "#FFFFFF"
  secondary: "#1D4E89"
  on-secondary: "#FFFFFF"
  accent: "#D97706"
  on-accent: "#0F172A"
  accent-soft: "#FEF3C7"
  on-accent-soft: "#92400E"
  surface: "#FFFFFF"
  on-surface: "#0F172A"
  surface-subtle: "#F8FAFC"
  on-surface-subtle: "#475569"
  surface-container: "#F1F5F9"
  on-surface-container: "#0F172A"
  border: "#E2E8F0"
  outline: "#CBD5E1"
  outline-variant: "#E2E8F0"
  text-primary: "#0F172A"
  text-muted: "#475569"
  status-published: "#DCFCE7"
  on-status-published: "#166534"
  status-draft: "#F1F5F9"
  on-status-draft: "#475569"
  badge-pdf: "#FEE2E2"
  on-badge-pdf: "#991B1B"
  badge-docx: "#DBEAFE"
  on-badge-docx: "#1E40AF"
  badge-pptx: "#FFEDD5"
  on-badge-pptx: "#9A3412"
```

## Typography

Sistem tipografi memadukan **Plus Jakarta Sans** (SemiBold dan Bold) untuk judul yang berwibawa namun modern, serta **Inter** (Regular, Medium, SemiBold) untuk teks isi, navigasi, dan metadata agar tetap tajam pada layar desktop 1366px maupun mobile 360px.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.2px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Inter"
    fontSize: 18px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0px
  label-md:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 0.3px
```

## Layout & Spacing

Pada **Desktop 1366px**, tata letak menggunakan container `max-w-7xl` (1280px) dengan grid 12 kolom, padding horizontal 32px, dan bilah navigasi satu baris. Pada **Mobile 360px**, seluruh konten tersusun dalam tumpukan 1 kolom dengan padding horizontal 16px, menu hamburger drawer, target sentuh minimum 44px, dan nol horizontal overflow.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  section-mobile: 40px
  page-desktop: 32px
  page-mobile: 16px
```

## Elevation & Depth

Hierarki visual dibangun melalui **Low-Contrast Outlines** dan lapisan permukaan (`#FFFFFF` di atas `#F8FAFC`) dengan garis tepi tipis `#E2E8F0`. Kartu interaktif menggunakan bayangan halus hanya saat hover (`shadow-sm`), menghindari bayangan berat yang mengganggu ketenangan editorial.

## Shapes

Sudut membulat yang moderat memberikan kesan ramah namun tetap formal dan terstruktur. Tombol dan lencana menggunakan radius yang proporsional terhadap kontainer induknya.

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  full: 9999px
```

## Motion & Micro-interaction

Transisi berlangsung cepat dan halus untuk menjaga responsivitas tanpa efek dekoratif yang berlebihan. Perubahan warna tombol dan border kartu terjadi dalam 150ms, sedangkan buka-tutup drawer navigasi mobile menggunakan kurva decelerate 250ms.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Nada Bicara**: Otoritatif, informatif, dan mengayomi pendidik. Menggunakan Bahasa Indonesia baku yang hangat dan mudah dipahami.
- **Kapitalisasi**: Title Case untuk judul seksi, nama program studi, dan label tombol utama; Sentence case untuk deskripsi dan kutipan.
- **Label Aksi**: Gunakan kata kerja yang jelas (`Jelajahi Perangkat Ajar`, `Lihat Program Studi`, `Unduh`, `Selengkapnya`).
- **Format Angka & Tanggal**: Gunakan pemisah ribuan titik (`1.200+`) dan format tanggal Indonesia (`24 Desember 2026`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
