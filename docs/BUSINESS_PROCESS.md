# Remobi — Business Process & Alur Kerja

> Dokumen alur bisnis aplikasi Remobi (Rental Mobil Management System), disusun dari analisis source code (`main`, commit `62428ef`). Status & transisi diambil langsung dari enum database dan logika controller.

---

## 1. Peta Modul

```
┌─────────────────────────────────────────────────────────────────┐
│                        DASHBOARD (Ringkasan)                     │
├──────────────┬──────────────┬───────────────┬───────────────────┤
│  PENJUALAN   │  OPERASIONAL │  KEUANGAN     │  MANAJEMEN        │
├──────────────┼──────────────┼───────────────┼───────────────────┤
│ CRM          │ Booking      │ Payment       │ Armada (Units)    │
│ Quotation    │ Serah Terima │ Invoice       │ Supir (Drivers)   │
│ Customer     │ Inspection   │ Midtrans      │ Vendor + Settlemt │
│ Promo/Harga  │ Maintenance  │ Keuangan      │ Asuransi          │
│ Blacklist    │ GPS Tracking │ Pajak/Report  │ Payroll (HR)      │
│ Notifikasi   │ Konflik Drvr │ Laporan       │ Users (RBAC*)     │
└──────────────┴──────────────┴───────────────┴───────────────────┘
*RBAC belum aktif — lihat catatan audit
```

---

## 2. Alur Utama: Lead → Deal → Booking → Selesai

```mermaid
flowchart TD
    A[Lead Baru Masuk] --> B{Sumber?}
    B -->|walk_in / referral /| B2[telepon / WA / IG / website]
    B2 --> C[Lead status: BARU]
    C --> D[Follow-up: telepon / WA / email / visit]
    D --> E[dihubungi]
    E --> F[negosiasi]
    F -->|menolak| G[batal / lost]
    F -->|deal| H[DEAL]
    H --> I[Buat QUOTATION draft]
    I --> J[kirim → status: sent]
    J --> K{Customer setuju?}
    K -->|expired / rejected| L[Quotation closed]
    K -->|accepted| M[Konversi → BOOKING]
    M -.auto.-> M2[Customer dibuat otomatis jika belum ada]
```

**Pipeline CRM (tahapan lead):** `prospect → qualified → quotation_sent → negotiation → deal | lost`

**Status quotation:** `draft → sent → accepted | rejected | expired` — hanya `accepted` yang bisa dikonversi menjadi booking (sekali konversi, terkunci).

---

## 3. Siklus Booking (Rental Harian — short_term)

```mermaid
flowchart TD
    S0[Booking: inquiry] -->|"konfirmasi + unit & driver dipilih"| S1[booked]
    S1 -->|serah terima unit ke customer| S2[active]
    S2 -->|unit kembali + inspeksi akhir| S3[completed]
    S1 & S2 -->|batal| X[cancelled]

    subgraph "Sebelum ACTIVE"
        P1[Kontrak + Jaminan<br/>KTP / BPKB / Deposit]
        P2[Pembayaran DP<br/>tunai/transfer/kartu/qris<br/>atau Midtrans online]
        P3[Inspeksi AWAL<br/>kondisi unit + BBM<br/>fuel: full_to_full / bayar_pemakaian]
    end
    S1 --> P1 & P2 & P3 --> S2

    subgraph "Saat CLOSED"
        Q1[Inspeksi AKHIR<br/>status: lulus / perlu_perbaikan / gagal]
        Q2[Pelunasan]
        Q3[Denda / extra km / BBM]
    end
    S2 --> Q1 & Q2 & Q3 --> S3
```

> ⚠️ **Catatan dev (bug):** enum DB = `inquiry, booked, active, completed, cancelled`, tetapi validasi controller memakai `pending, confirmed, ...` — **tidak sinkron**. Status yang aman dipakai UI: ikuti enum DB.

---

## 4. Alur Pembayaran & Midtrans

```
[DP] ──► [pelunasan] ──► selesai
   ├─ [denda]   (terlambat kembali, kerusakan)
   ├─ [extra]   (km melebihi, BBM, driver lembur)
   └─ [refund]  (pembatalan/pelbih bayar)

Metode: tunai | transfer | kartu | qris
Online: tombol bayar → Midtrans Snap → URL pembayaran
        → webhook notifikasi (signature terverifikasi)
        → status: settlement/capture = LUNAS (tgl_bayar otomatis)
```

---

## 5. Siklus Hidup Armada

```
          ┌──────────────┐
          │  available   │◄──────────────┐
          └──────┬───────┘               │ (unit dikembalikan &
                 │ booking aktif         │  inspeksi lulus)
                 ▼                       │
          ┌──────────────┐    masuk      │
          │   rented     │──────────►┌───┴────────┐
          └──────────────┘  bengkel  │maintenance │
                 │                  └────────────┘
                 │ pensiun / dijual
                 ▼
     ┌──────────────────────┐
     │ retired / sold       │
     └──────────────────────┘

Kepemilikan:
  • owned  = unit milik sendiri (metode_beli: cash / kredit)
  • vendor = unit mitra → masuk ke modul Vendor Settlement

Dokumen: STNK & KIR dipantau scheduler harian 08:00
         → H-30 otomatis buat notifikasi ke dashboard
```

---

## 6. Vendor Partnership (Unit Mitra)

```mermaid
flowchart LR
    V[Vendor mitra] --> VC[Kontrak Vendor<br/>fee: persentase / fixed<br/>cycle: per_booking / bulanan]
    VC --> B[unit vendor ikut direntalkan]
    B --> ST[Settlement outstanding]
    ST -->|bayar sebagian| ST2[partial]
    ST2 & ST -->|lunas| SP[paid]
```

---

## 7. Asuransi (Klaim)

```
Policy (per unit) → Insiden/klaim (claim)
   → Estimasi biaya (estimate)
   → Dokumen pendukung (documents)
   → Pembayaran klaim (claim_payments)
```

---

## 8. SDM & Payroll

```
Employee (karyawan) ──► Payroll Period (per periode)
                          └─► Payroll Items (gaji, bonus, potongan per karyawan)
Supir: status aktif / cuti  •  Konflik driver terdeteksi otomatis (double booking)
```

---

## 9. Notifikasi & Scheduler

| Trigger | Waktu | Output |
|---|---|---|
| STNK/KIR H-30 | Harian 08:00 | Notifikasi dashboard (CheckDocumentExpiry) |
| Booking baru/selesai | Event | WhatsApp via Fonnte (perlu token) + template |
| Follow-up CRM | Manual | Log notifikasi per channel |

---

## 10. Laporan

- **Revenue** — per bulan / customer top-10 / unit top-10 (PDF export)
- **Utilization** — tingkat pemakaian armada
- **Driver** — performa supir
- **Customer** — repeat order & nilai
- **Lainnya** — invoice, pajak (tax report), analytics harian

---

## 11. Peran Pengguna (desain — RBAC belum aktif)

| Modul | Superadmin | Admin | Operator | CS |
|---|---|---|---|---|
| Users & role | ✓ | ✓ | — | — |
| Keuangan/Payroll | ✓ | ✓ | — | — |
| Booking & armada | ✓ | ✓ | ✓ | ✓ |
| CRM & quotation | ✓ | ✓ | ✓ | ✓ |
| Harga & promo | ✓ | ✓ | — | ✓ |
| Laporan | ✓ | ✓ | ✓ (terbatas) | — |

> Matriks ini **desain target** — implementasi middleware role masih TODO (lihat audit).

---

## 12. Blacklist & Manajemen Risiko

- Customer bermasalah → `BlacklistReference` + `CustomerRiskLog` → blokir booking berikutnya
- Sumber lead dicatat (`sumber`) untuk ukur efektivitas channel marketing
- `CrmCampaign` untuk tracking campaign → leads
