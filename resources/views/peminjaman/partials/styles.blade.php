<style>
/* Semua gaya dibatasi di dalam .pm supaya tidak bentrok dengan halaman lain */
.pm h1 { font-size: 28px; color: var(--maroon, #681d25); margin: 0 0 6px; }
.pm h2 { font-size: 20px; color: var(--maroon, #681d25); margin: 0 0 6px; }
.pm .muted { color: #8a7a72; font-size: 14px; margin: 0 0 18px; }

.pm .card { background: #fff; border: 1px solid var(--border, #eee5d5); border-radius: 14px; padding: 20px 22px; margin-bottom: 22px; }
.pm .tabs { display: flex; gap: 8px; flex-wrap: wrap; margin: 10px 0 16px; }
.pm .tabs a { padding: 6px 14px; border: 1px solid var(--border, #eee5d5); border-radius: 999px; text-decoration: none; font-size: 14px; background: #fff; color: #665e54; }
.pm .tabs a.on { background: var(--maroon, #681d25); color: #fff; border-color: var(--maroon, #681d25); }

.pm .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 14px; align-items: end; }
.pm label { display: block; font-size: 13px; color: #8a7a72; margin-bottom: 4px; }
.pm input, .pm select { width: 100%; padding: 9px 11px; border: 1px solid #d9ccb6; border-radius: 8px; font: inherit; background: #fff; color: inherit; }

.pm .btn { display: inline-block; border: 0; background: var(--maroon, #681d25); color: #fff; padding: 10px 18px; border-radius: 8px; cursor: pointer; font: inherit; font-weight: bold; text-decoration: none; width: auto; }
.pm .btn:hover { background: var(--maroon-dark, #4a1219); }
.pm .btn-sm { padding: 6px 12px; font-size: 13px; }
.pm .btn-gold { background: var(--gold, #d4af37); color: #3a2a00; }
.pm .btn-gold:hover { background: #bf9b2c; }
.pm .btn-danger { background: #b3261e; }
.pm .btn-danger:hover { background: #8f1d17; }
.pm .btn-light { background: #f1e7d3; color: var(--maroon, #681d25); }

.pm table { width: 100%; border-collapse: collapse; font-size: 14px; }
.pm th { text-align: left; color: #8a7a72; font-weight: normal; font-size: 12px; letter-spacing: 1px; text-transform: uppercase; padding: 8px 10px; border-bottom: 1px solid var(--border, #eee5d5); }
.pm td { padding: 12px 10px; border-bottom: 1px solid var(--border, #eee5d5); vertical-align: top; }
.pm .scroll { overflow-x: auto; }
.pm .small { font-size: 12px; color: #8a7a72; }

.pm .badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: bold; }
.pm .b-menunggu { background: #fff1c9; color: #7a5a00; }
.pm .b-disetujui { background: #dcecff; color: #124a8a; }
.pm .b-ditolak { background: #fde0de; color: #8a1a14; }
.pm .b-diserahkan { background: #e3dcf7; color: #3f2c8a; }
.pm .b-dikembalikan { background: #daf1de; color: #1c6b2d; }
.pm .k-baik { color: #1c6b2d; }
.pm .k-rusak { color: #b36a00; }
.pm .k-hilang { color: #b3261e; }

.pm .act { display: grid; gap: 8px; min-width: 220px; }
.pm .act .btns { display: flex; gap: 6px; flex-wrap: wrap; }
.pm .inline { display: grid; gap: 6px; min-width: 200px; }

.pm .alert { padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 14px; }
.pm .alert-ok { background: #daf1de; color: #1c6b2d; }
.pm .alert-err { background: #fde0de; color: #8a1a14; }
.pm .alert-err ul { margin: 0; padding-left: 18px; }
.pm .empty { color: #8a7a72; padding: 18px 0; }
.pm .k-sebagian { color: #b36a00; }
.pm .b-terlambat { background: #fde0de; color: #8a1a14; }
.pm .row3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px; }
.pm .row3 label { font-size: 11px; margin-bottom: 2px; }
.pm .hint { font-size: 12px; color: #8a7a72; margin: 4px 0 0; }
.pm .warn { background: #fff1c9; color: #7a5a00; padding: 12px 16px; border-radius: 10px; font-size: 14px; }
</style>
