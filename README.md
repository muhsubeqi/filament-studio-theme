# Filament Studio Theme (`muhsubeqi/filament-studio-theme`)

Plugin tema **Filament v5** bergaya Editorial Studio — siap dipakai ulang di proyek Laravel + Filament v5 lainnya hanya dengan 1 baris `->plugin(StudioThemePlugin::make())`.

## Preview

### Admin Dashboard Theme
![Filament Studio Theme — Dashboard Preview](art/theme-preview.jpg)

### Optional Studio Split Login Page
![Filament Studio Theme — Studio Login Preview](art/login-preview.jpg)

## Fitur Desain yang Disertakan

- **Customizable Dark Full-Height Sidebar**: sidebar gelap penuh dari pojok kiri atas hingga bawah, bebas scrollbar visual, warna background & active item bisa dikustomisasi langsung lewat fluent API.
- **Precision Collapsed Icon Rail (`4.5rem`)**: saat sidebar di-collapse di desktop, setiap menu tampil sebagai tile kotak `40×40px` rapi lengkap dengan indikator titik amber saat ada badge notifikasi.
- **Refined Glass Topbar & Tombol Collapse `<<` / `>>`**: topbar warm-white translucent (`backdrop-filter`), tombol collapse/expand kotak `36×36px` (`0.625rem`) dengan ikon `chevron-double-left` / `chevron-double-right` & micro-animation geser arah.
- **Left-Aligned Global Search & Borderless Desktop User Profile**: kolom pencarian (`Ctrl+K` / `Cmd+K`) berada rapi di sebelah kanan tombol collapse, sementara di kanan tampil profil user (Avatar + Nama + Email + Chevron) tanpa kotak pill.
- **Warm Editorial Canvas (`#faf9f6`)**: kartu stat, section, tab, dan tabel dengan sudut `1rem`, hairline border `#e7e5e4`, tipografi **Plus Jakarta Sans**, dan tombol primary **Cobalt Blue (`#1d4ed8`)**.
- **Opsional Studio Split Login Page**: halaman login 2 kolom yang teksnya bisa dikustomisasi penuh.

---

## Persyaratan

- PHP `^8.3` / `8.4`
- Laravel `12` / `13`
- Filament `^5.0`

---

## Cara Instalasi di Proyek Filament Lain

### Opsi A — Via Local Path Repository

1. Salin folder `filament-studio-theme/` ke proyek tujuan (mis. `packages/filament-studio-theme/`).
2. Tambahkan blok `repositories` di `composer.json` proyek tujuan:

```json
"repositories": [
    {
        "type": "path",
        "url": "packages/filament-studio-theme",
        "options": {
            "symlink": true
        }
    }
]
```

3. Install paket dan publish aset Filament:

```bash
composer require muhsubeqi/filament-studio-theme:@dev
php artisan filament:assets
```

### Opsi B — Via GitHub / Packagist

Jika sudah di-push ke GitHub (`https://github.com/muhsubeqi/filament-studio-theme.git`) atau dipublikasikan ke Packagist:

```bash
composer require muhsubeqi/filament-studio-theme
php artisan filament:assets
```

---

## Cara Penggunaan

### 1. Penggunaan Minimal (Default)

```php
use Filament\Panel;
use Muhsubeqi\FilamentStudioTheme\StudioThemePlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->default()
        ->id('admin')
        ->path('admin')
        ->plugin(
            StudioThemePlugin::make()
                ->brandName('NamaApp')
                ->brandSubtitle('Admin Studio')
        );
}
```

### 2. Penggunaan Lengkap (Custom Warna Sidebar + Studio Login Page)

```php
use Filament\Panel;
use Muhsubeqi\FilamentStudioTheme\StudioThemePlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->default()
        ->id('admin')
        ->path('admin')
        ->plugin(
            StudioThemePlugin::make()
                ->brandName(fn (): string => config('app.name'))
                ->brandSubtitle('Admin Studio')
                ->sidebarWidth('16.5rem')
                ->sidebarBackground('#0f172a')
                ->sidebarActiveColor(
                    background: 'rgba(16, 185, 129, 0.18)',
                    border: 'rgba(52, 211, 153, 0.35)',
                    icon: '#34d399',
                    text: '#ffffff',
                )
                ->accentColor('#059669', '#047857')
                ->studioLogin()
                ->loginCopy(
                    eyebrow: 'Operations Studio',
                    headline: 'Your operations control center in one dashboard.',
                    description: 'Manage resources, users, transactions, and system settings cleanly, quickly, and securely.',
                    highlights: [
                        ['title' => 'Centralized Management', 'description' => 'Manage all resources and operations from a unified panel.'],
                        ['title' => 'Fast Navigation', 'description' => 'Compact collapsible sidebar, Ctrl+K global search, and focused workflows.'],
                        ['title' => 'Built-in Security', 'description' => 'Protected by encrypted sessions and role-based access control.'],
                    ],
                )
                ->backHomeUrl(url('/'), 'Back to Website')
        );
}
```

---

## Referensi API Konfigurasi

| Method | Default | Deskripsi |
| :--- | :--- | :--- |
| `->brandName(string\|Closure $name)` | `config('app.name')` | Nama brand di logo sidebar & halaman login. |
| `->brandSubtitle(string $subtitle)` | `'Admin Studio'` | Subjudul monospace kecil di bawah nama brand. |
| `->sidebarWidth(string $width)` | `'16.5rem'` | Lebar sidebar saat terbuka di desktop. |
| `->sidebarBackground(string $color)` | `'#0c0a09'` | Warna background sidebar (expanded & collapsed). |
| `->sidebarActiveColor(string $background, ?string $border, ?string $icon, ?string $text)` | Cobalt soft | Warna background, border, ikon, dan teks item sidebar aktif. |
| `->accentColor(string $color, ?string $hover)` | `'#1d4ed8'` | Warna aksen utama (tombol primary, focus ring search, hover ikon topbar). |
| `->studioLogin(bool\|string $login = true)` | `false` | `false` = pakai login bawaan Filament (`->login()`); `true` = pakai halaman Studio Login (bahasa Inggris); `CustomLogin::class` = pakai kelas Login custom Anda sendiri. |
| `->loginCopy(...)` | *(English default)* | Menyesuaikan `eyebrow`, `headline`, `description`, `highlights`, `cardEyebrow`, dan `footerNote` pada halaman login. |
| `->backHomeUrl(?string $url, string $label)` | `url('/')` / `'Back to Home'` | URL & label tombol kembali pada halaman login. |
| `->brandLogos(bool $condition = true)` | `true` | Memakai logo expanded & collapsed bawaan plugin. |
| `->doubleChevronIcons(bool $condition = true)` | `true` | Mengganti ikon collapse/expand sidebar menjadi `chevron-double-left` & `chevron-double-right`. |
| `->fullContentWidth(bool $condition = true)` | `true` | Mengatur `maxContentWidth(Width::Full)`. |

---

## Publish CSS atau Blade Views (Opsional)

```bash
php artisan vendor:publish --tag=studio-theme-css
php artisan vendor:publish --tag=studio-theme-views
```

## Troubleshooting

- **CSS tema belum muncul setelah install**: jalankan `php artisan filament:assets` dan `php artisan optimize:clear`, lalu hard-refresh browser (`Ctrl+Shift+R`).
- **Ingin menonaktifkan Dark Mode di panel**: tambahkan `->darkMode(false)` pada `AdminPanelProvider`.
