# Taqriz.uz — Ilmiy va ommabop maqolalarni taqrizlash portali

“Web dasturlashga kirish” mustaqil ta’lim ishi, **9-mavzu**: *Ilmiy va ommabop maqolalarni taqrizlash portali*.
Bo‘limlar: **Maqolalar · Yo‘nalishlar · Taqrizlar · Versiyalar**.
Asosiy jarayon: maqolani topshirish → taqriz olish → tuzatish (yangi versiya) → qabul qilish → nashr qilish.

Texnologiyalar: sof PHP (frameworksiz) MVC + MySQL (PDO) + HTML/CSS/JavaScript.

## Ishga tushirish (MySQL — asosiy variant, §5.11)
1. PHP 8.1+ (kengaytmalar: pdo, pdo_mysql, mbstring, fileinfo) va MySQL 8 / MariaDB 10.4+ o‘rnatilgan bo‘lsin.
2. Baza yaratish va import:
   ```bash
   mysql -u root -p < database/schema.sql   # bazani + jadvallarni yaratadi
   mysql -u root -p ilmiy_portal < database/seed.sql   # 22 maqola, 6 yo‘nalish, versiyalar, taqrizlar, sinov hisoblari
   ```
   (phpMyAdmin orqali ham import qilish mumkin.)
3. Sozlamalar: `config/config.php` dagi `db_*` qiymatlar faqat muhit o‘zgaruvchilaridan olinadi.
   Lokal uchun `.env.example`ni nusxalab, serverga ENV sifatida bering (`DB_HOST, DB_USER, DB_PASS, DB_NAME`). Parolni repoga yozmang.
4. PHP yuklash limitlari (code `ini_set` bilan 21 MB ga ko‘taradi; serverda `upload_max_filesize=21M, post_max_size=22M` bo‘lsa ham yaxshi):
   ```bash
   php -S localhost:8000 -t public public/index.php
   ```
   Apache bilan: veb-root sifatida **`public/`** katalogini ko‘rsating (`.htaccess` rewrite tayyor).
5. Brauzerda http://localhost:8000 ni oching.

### Demo (SQLite) — faqat lokal tez tekshiruv uchun
MySQL talab qilinadi; quyidagisi faqat “bir tıkda ko‘rish” uchun zaxira rejim:
```bash
DB_DRIVER=sqlite php -S localhost:8000 -t public public/index.php
```
Birinchi ochilishda `storage/database.sqlite` avtomatik yaratiladi va `seed.sql` undan yuklanadi.
Asosiy topshiriladigan variant — MySQL (`database/schema.sql` + `database/seed.sql`).

## Sinov hisoblari (3 rol, §5.5)
| Rol | Email | Parol |
|---|---|---|
| Administrator | admin@taqriz.uz | admin123 |
| Muharrir | editor@taqriz.uz | editor123 |
| Muallif | author@taqriz.uz | author123 |

Qo‘shimcha mualliflar: malika@taqriz.uz, sardor@taqriz.uz (parol: author123).
Parollar `password_hash()` bilan xeshlangan. Hashlarni qayta yaratish kerak bo‘lsa: `php database/seed.php`.

## Himoyada ko‘rsatish ketma-ketligi (§8.5 qisqacha)
1. Bosh sahifa + 4 bo‘limni tanishtirish. 2. ER-modelni tushuntirish (`docs/HISOBOT.md`).
3. CRUD: maqola va yo‘nalish yaratish/tahrirlash/o‘chirish. 4. Qidiruv + 2 filtr + saralash + sahifalash.
5. Rollar: muallif → muharrir → admin almashib kirish; taqiqlangan amallar (muallif taqriz yoza olmasligi, boshqasining maqolasini tahrirlay olmasligi).
6. Asosiy jarayon: qoralama → taqrizga yuborish → “Tuzatish kerak” taqrizi → v2 versiya → qabul → nashr. Taqiqlangan o‘tish: nashr qilingan maqolaga versiya qo‘shib bo‘lmasligi, “Taqrizda” bo‘lmagan maqolaga ikkinchi taqriz yozib bo‘lmasligi.
7. Fayllar: `docs/namunalar/` dagi rasm/PDF/video yuklash; `.php` fayl rad etilishi.
8. Aloqa xabari (bazada + boshqaruvda) va filtrli CSV eksport.
9. Boshqa qurilmadan ochish: serverni `0.0.0.0:8000` bilan ishga tushirib, telefon/similar qurilmadan IP orqali kirish.

## Tuzilma (§5.2 tavsiyasi)
```
public/index.php            yagona kirish nuqtasi + marshrutlar
public/assets/              CSS + JS
app/Core/                   Router, Database(PDO), View, Auth, Validator, FileUploader, Mailer, helpers
app/Models/                 User, Category, Article, Review, ArticleVersion, FileItem, ContactMessage
app/Controllers/            Home, Article, Category, Review, Version, Auth, Admin, Contact, File
app/Views/                  layout + barcha sahifalar
config/                     config.php (ENV dan), .env.example
storage/uploads/{image,pdf,video}/   yuklangan fayllar (public'dan tashqarida)
database/                   schema.sql, seed.sql, schema_sqlite.sql (demo), seed.php
docs/                       HISOBOT.md, SINOVLAR.md, namunalar/ (rasm, PDF, video)
```

## Xavfsizlik (§5.6)
Server validatsiyasi · PDO prepared statement · saralash whitelist · `htmlspecialchars` + `cleanHtml()` (faqat ruxsat etilgan teglar) · CSRF token har POST da · sessiya cookie HttpOnly+SameSite (+HTTPSda Secure) · kirishda `session_regenerate_id` · 15 daqiqada 5 noto‘g‘ri kirishdan keyin blok · faylda hajm+kengaytma+MIME va tasodifiy nom · CSV formula-inyeksiya himoyasi · maxfiy qiymatlar faqat ENV da.
