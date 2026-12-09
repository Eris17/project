# Menu digjitale për restorant (Furra e Vjetër)

Projekt për lëndën **Shkolla Digjitale, PHP dhe MySQL**. Klientët shohin menunë sipas
kategorive pa hyrë në llogari, ndërsa administratori e menaxhon nga një panel privat.

- Menuja publike: `index.php`
- Paneli i adminit: `admin/login.php`
- Teknologjitë: PHP (PDO), MySQL, HTML, CSS, JavaScript. Pa framework-e.

## Si niset projekti (localhost me XAMPP)

1. Instalo [XAMPP](https://www.apachefriends.org/) (ose WAMP/MAMP) dhe nise **Apache** dhe **MySQL** nga paneli i tij.
2. Kopjo dosjen e projektit te `C:\xampp\htdocs\menu-digjitale-restorant` (në macOS/Linux: `htdocs` e XAMPP-it).
3. Hap `http://localhost/phpmyadmin`, shtyp **New** dhe krijo një databazë me emrin `restaurant_menu`
   (collation: `utf8mb4_unicode_ci`).
4. Zgjidhe databazën, shko te **Import**, zgjidh skedarin `database.sql` dhe shtyp **Import**.
   Kjo krijon tabelat `categories`, `menu_items`, `admins` dhe 4 kategori me 12 artikuj demo.
5. (Në ZIP-in për Laragon `config.php` është krijuar tashmë me `SETUP_KEY` = `laragon-setup-2026`.) Përndryshe kopjo `config.example.php` dhe quaje `config.php`. Në XAMPP vlerat e databazës janë zakonisht të sakta si janë
   (`localhost`, `restaurant_menu`, `root`, pa fjalëkalim). Ndrysho `SETUP_KEY` me një kod të tëndin (min. 8 karaktere).
6. Hap `http://localhost/menu-digjitale-restorant/`. Duhet të shfaqet menuja.
7. Krijo adminin: hap `http://localhost/menu-digjitale-restorant/admin/setup.php`, shkruaj `SETUP_KEY`-n,
   zgjidh emrin e përdoruesit dhe një fjalëkalim (min. 10 karaktere).
8. Hyr te `http://localhost/menu-digjitale-restorant/admin/login.php`.

> `database.sql` nuk përmban asnjë llogari admini ose fjalëkalim. Admini krijohet vetëm nga `admin/setup.php`,
> që punon një herë dhe bllokohet sapo ekziston një admin.

## Ku hapet paneli i adminit

`/admin/login.php`, p.sh. `https://emri-yt.infinityfreeapp.com/admin/login.php`. Pas hyrjes ke:
**Paneli** (përmbledhje), **Artikujt** (lista, ndrysho, fshi), **Artikull i ri**, **Kategoritë** (shto, ndrysho emrin, fshi).
Butoni **Dil** mbyll sesionin.

## Struktura e projektit

```
index.php                 Menuja publike (lexon nga MySQL)
config.example.php        Shembull konfigurimi (ngarkohet në GitHub)
config.php                Konfigurimi real (NUK ngarkohet në GitHub, e krijon vetë)
database.sql              Tabelat + të dhënat demo
.gitignore  .htaccess
admin/
  login.php  logout.php   Hyrje dhe dalje
  setup.php               Krijimi i adminit të parë (një herë)
  dashboard.php           Paneli kryesor
  items.php               Lista e artikujve
  add-item.php            Shtim
  edit-item.php           Ndryshim
  delete-item.php         Konfirmim + fshirje (POST)
  categories.php          Shto / ndrysho emrin / fshi kategori
includes/
  bootstrap.php           Fillimi i përbashkët
  functions.php           PDO, sesion, CSRF, validim
  layout.php              Kreu dhe fundi i panelit
  item_form.php           Formulari i përbashkët i artikullit
assets/css/style.css      Dizajni i menusë publike
assets/css/admin.css      Dizajni i panelit
assets/js/script.js       Navigimi i kategorive (menu publike)
assets/js/admin.js        Menyja në telefon, konfirmime
```

## Siguria

- **PDO me prepared statements** (`ATTR_EMULATE_PREPARES = false`). Asnjë ndryshore nuk futet direkt në SQL.
- **`password_hash()` / `password_verify()`** për fjalëkalimet (`admins.password_hash`).
- **`htmlspecialchars()`** (përmes funksionit `e()`) për çdo tekst nga databaza ose nga përdoruesi.
- **Tokena CSRF** në çdo formular POST (login, logout, shtim, ndryshim, fshirje, kategori), të krahasuar me `hash_equals()`.
- Veprimet që ndryshojnë të dhëna bëhen vetëm me **POST**. Fshirja e artikullit kalon te një faqe konfirmimi.
- Sesion me `HttpOnly`, `SameSite=Lax`, `Secure` (në HTTPS), `session_regenerate_id()` pas hyrjes dhe skadim pas 30 minutash pa aktivitet.
- Bllokim i shkurtër pas 5 përpjekjesh të gabuara për hyrje.
- Faqet e panelit pa hyrje ridrejtohen te `login.php`.
- Validim: emri nuk mund të jetë bosh, çmimi nuk mund të jetë negativ, kategoria duhet të ekzistojë. Çmimi ruhet si `DECIMAL(8,2)`.
- `.htaccess` bllokon `config.php`, `database.sql` dhe dosjen `includes/` nga shfletuesi.

---

## Publikimi në InfinityFree (hap pas hapi)

> Ndërfaqja e InfinityFree mund të ndryshojë pak. Emrat më poshtë janë të orientuar nga paneli i tyre aktual.

### 1. Krijo hostimin
1. Hap [infinityfree.com](https://www.infinityfree.com/), shtyp **Sign Up** dhe krijo llogari.
2. Te **Create Account** zgjidh **Free Subdomain**, shkruaj emrin (p.sh. `furra-emri`) dhe zgjidh një prapashtesë
   (p.sh. `.infinityfreeapp.com`). Vendos një fjalëkalim për llogarinë e hostimit dhe shtyp **Create Account**.
3. Prit disa minuta derisa statusi të bëhet **Active**.

### 2. Krijo databazën MySQL
1. Në **Client Area** shtyp **Control Panel** të llogarisë së hostimit.
2. Hap **MySQL Databases**, shkruaj një emër (p.sh. `menu`) dhe shtyp **Create Database**.
3. Shëno **MySQL Hostname** (p.sh. `sql123.infinityfree.com`), **emrin e plotë të databazës** (p.sh. `if0_12345678_menu`),
   **MySQL Username** (p.sh. `if0_12345678`) dhe fjalëkalimin e hostimit. Këto nuk janë vlerat e localhost-it.

### 3. Importo database.sql
1. Te **MySQL Databases** shtyp **phpMyAdmin** pranë databazës tënde.
2. Zgjidhe databazën në të majtë, hap skedën **Import**, zgjidh `database.sql` nga kompjuteri dhe shtyp **Import**.
3. Kontrollo që shfaqen tabelat `admins`, `categories`, `menu_items`.

### 4. Përgatit konfigurimin
Në kompjuter, kopjo `config.example.php` si `config.php` dhe vendos:
- `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` me të dhënat nga hapi 2;
- `SETUP_KEY` me një kod të gjatë dhe unik;
- `FORCE_HTTPS` = `true`;
- `APP_DEBUG` = `false`.

### 5. Ngarko skedarët
1. Hap **Online File Manager** (ose përdor FTP me FileZilla).
2. Hyr në dosjen **`htdocs`** të nën-domenit dhe fshi skedarët e paracaktuar (p.sh. `index2.html`).
3. Ngarko **përmbajtjen** e projektit, që `index.php` të jetë drejtpërdrejt në `htdocs`:
   `index.php`, `config.php`, `.htaccess`, dhe dosjet `admin/`, `includes/`, `assets/`.
4. **Mos ngarko** `database.sql`, dosjen `.git`, `README.md` dhe `config.example.php`.

### 6. HTTPS
Hap `https://emri-yt.infinityfreeapp.com/` dhe kontrollo që shfaqet kyç i sigurt. Nëse nën-domeni nuk ofron HTTPS,
përdor një host tjetër (p.sh. AwardSpace). Me `FORCE_HTTPS = true` paneli nuk hapet me HTTP të thjeshtë.

### 7. Krijo adminin dhe testo
1. Hap `https://emri-yt.infinityfreeapp.com/admin/setup.php`, shkruaj `SETUP_KEY`-n dhe krijo adminin me **fjalëkalim unik**.
2. Fshi `admin/setup.php` nga File Manager (opsionale, por e këshillueshme).
3. Hyr te `/admin/login.php` dhe bëj provat e listuara më poshtë.

### Provat para dorëzimit (në dritare private)
1. Hap linkun e menusë në një dritare private. Duhet të shfaqen kategoritë dhe artikujt.
2. Hyr në panel, shto një artikull te një kategori. Rifresko menunë publike dhe kontrollo që shfaqet te kategoria e duhur.
3. Ndrysho emrin ose çmimin e artikullit. Kontrollo që ndryshimi shfaqet te menuja.
4. Fshi artikullin (me konfirmim). Kontrollo që nuk shfaqet më.
5. Provo të hapësh `/admin/dashboard.php` pa hyrë. Duhet të të ridrejtojë te login-i.
6. Provo hyrjen dhe daljen. **Mos dërgo fjalëkalime me linket e dorëzimit.**

---

## Ngarkimi në GitHub si repository Public (hap pas hapi)

### Mënyra A: me Git (e rekomanduar)
1. Krijo llogari te [github.com](https://github.com/) dhe instalo [Git](https://git-scm.com/downloads).
2. Në GitHub shtyp **New repository**, shkruaj emrin (p.sh. `menu-digjitale-restorant`), zgjidh **Public**.
   Mos shto README, `.gitignore` ose licencë (i ke tashmë) dhe shtyp **Create repository**.
3. Në terminalin e VS Code, brenda dosjes së projektit:
   ```bash
   git init
   git add .
   git status
   ```
   **Kontrollo në `git status` që `config.php` NUK shfaqet.** Duhet të jetë i përjashtuar nga `.gitignore`.
   ```bash
   git commit -m "Menu digjitale për restorant"
   git branch -M main
   git remote add origin https://github.com/EMRI-YT/menu-digjitale-restorant.git
   git push -u origin main
   ```
4. Rifresko faqen e repository-t. Duhet të shohësh `index.php`, `admin/`, `assets/`, `database.sql`, `README.md`, `config.example.php`.
   Linku i repository-t është adresa e asaj faqeje.

### Mënyra B: përmes faqes së GitHub
Hap repository-n, shtyp **Add file → Upload files** dhe tërhiq skedarët e projektit. **Mos ngarko `config.php`.**

> Nëse `config.php` ka shkuar gabimisht në GitHub, ndrysho menjëherë fjalëkalimin e databazës në hostim dhe
> fshije skedarin nga repository-ja. Të dhënat që kanë qenë publike duhen konsideruar të kompromentuara.

---

## Përmbushja e kërkesave të profesorit

| Kërkesa (Project-1.docx) | Ku plotësohet |
|---|---|
| Menu publike në `index.php`, pa hyrje, me emrin e restorantit | `index.php`, `SITE_NAME` te `config.php` |
| Artikujt ndahen sipas kategorive, nga MySQL | `index.php` (JOIN `categories` / `menu_items`) |
| Emri, përshkrimi i shkurtër dhe çmimi në euro | `index.php`, `format_price()` në `includes/functions.php` |
| Së paku 3 kategori, 9 artikuj, 2+ për kategori | `database.sql`: 4 kategori, 12 artikuj, nga 3 secila |
| Faqja lexohet mirë në telefon | `assets/css/style.css` (responsive) |
| Login me sesion PHP, buton dalje, ridrejtim pa hyrje | `admin/login.php`, `logout.php`, `require_login()` |
| CRUD artikujsh, kategoria zgjidhet nga lista | `admin/items.php`, `add-item.php`, `edit-item.php`, `delete-item.php` |
| Ndryshimet shfaqen te `index.php` pa ndryshuar kodin | Menuja lexon çdo herë nga databaza |
| Shto dhe ndrysho emrin e kategorive | `admin/categories.php` |
| Konfirmim për fshirjen e artikujve | `admin/delete-item.php` (faqe konfirmimi) |
| Tabelat `categories`, `menu_items`, `admins` me kolonat e kërkuara | `database.sql` |
| `category_id` lidhet me `categories.id`; `DECIMAL(8,2)` | Çelës i huaj dhe `price DECIMAL(8,2)` te `database.sql` |
| Pa emra bosh, pa çmime negative | `validate_item()` + `CHECK (price >= 0)` |
| PDO me prepared statements, `password_hash/verify`, `htmlspecialchars` | `includes/functions.php`, `admin/*.php` |
| POST + token CSRF për veprimet që ndryshojnë të dhëna | Çdo formular, `csrf_check()` |
| SQL krijon tabelat + të dhëna demo, pa llogari reale | `database.sql` (`admins` bosh), `admin/setup.php` |
| Index në rrënjë; pa `database.sql` / `.git` në hostim; konfigurim privat | Hapat 4 dhe 5 të InfinityFree |
| HTTPS për panelin | `FORCE_HTTPS` te `config.php` |
| GitHub Public: `index.php`, `admin/`, CSS, `database.sql`, `README.md`, `config.example.php` | Struktura e projektit |
| README: nisja, importi i databazës, vendi i panelit | Ky skedar |
| `config.php` dhe `.env` jashtë GitHub me `.gitignore` | `.gitignore` |
| Dorëzo dy linke: menuja publike dhe repository-ja | Hapat e publikimit dhe të GitHub më sipër |
