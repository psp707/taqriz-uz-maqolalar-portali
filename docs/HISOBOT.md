# HISOBOT — 9-mavzu: Ilmiy va ommabop maqolalarni taqrizlash portali

## 1. Muammo va maqsad (§6.1 tartibida)
**Muammo:** ilmiy/ommabop maqolalar turli kanallarda tarqalib, ularning sifati, taqriz tarixi va qaysi tahrirda turganini kuzatish qiyin. **Maqsad:** maqola topshirish → taqriz → tuzatish → qabul → nashr jarayonini versiyalar bilan bog‘langan holda boshqaradigan portal yaratish.

**Foydalanuvchilar:** mehmon (faqat nashr qilinganlarni o‘qiydi) · **Muallif** (maqola yaratadi, versiya qo‘shadi, faqat o‘z yozuvlari) · **Muharrir** (taqriz yozadi, nashr qiladi, yo‘nalishlarni boshqaradi) · **Administrator** (hisoblar/rollar, to‘liq boshqaruv).

**To‘rtta mazmuniy bo‘lim:** Maqolalar, Yo‘nalishlar, Taqrizlar, Versiyalar.

## 2. Ma’lumotlar modeli (§5.3)
Predmet jadvallari: `categories`, `articles`, `versions`, `reviews` (4 ta ≥ 3). Yordamchilari: `users`, `files`, `contact_messages`, `login_attempts`.

```
categories 1 ──< articles >── 1 users(author)
articles   1 ──< versions        (UNIQUE(article_id, version_number); ON DELETE CASCADE)
articles   1 ──< reviews  >── 1 users(reviewer),  >── 0..1 versions(version_id, SET NULL)
articles   1 ──< files    >── 1 users(uploader)    (article o‘chirilsa SET NULL)
```

| Jadval | Asosiy ustunlar | Kalit/cheklov |
|---|---|---|
| categories | name, slug, description, icon, is_active | slug UNIQUE |
| articles | title, slug, category_id FK, author_id FK, abstract, keywords, body, status ENUM, featured, reading_time, view_count | slug UNIQUE; slug/category/author/status indeks |
| versions | article_id FK CASCADE, version_number, change_note, content_snapshot, created_by FK | UNIQUE(article, version_number) |
| reviews | article_id FK CASCADE, version_id FK SET NULL, reviewer_id FK, 3 ta baho 1–5 CHECK, decision ENUM, comment, suggestions | decision indeks |
| users/files/contact_messages/login_attempts | — | email UNIQUE; yordamchi jadvallar |

Kodlash: `utf8mb4`. Sinov ma’lumotlari: **22 maqola** (asosiy jadval ≥20), 6 yo‘nalish, 29 versiya, 18 taqriz, 5 foydalanuvchi (3 rol). `schema.sql` — tuzilma, `seed.sql` — ma’lumotlar.

**Bog‘liq yozuv siyosati:** yo‘nalishda maqola bo‘lsa o‘chirish rad etiladi (RESTRICT); taqriz tarixi bor maqola jismoniy o‘chirilmaydi — **arxivlanadi** (tarix saqlanadi, §5.4).

## 3. Asosiy jarayon algoritmi (§5.10)
Holatlar: `draft` (Qoralama) → `in_review` (Taqrizda) → taqriz qaroriga qarab `accepted` / `revision_needed` / `rejected` → (tuzatishda muallif v(N+1) qo‘shadi → yana `in_review`) → `published` (Nashr) → `archived`.
1. Muallif maqola yaratadi — holat draft, v1 versiya avtomatik yaratiladi.
2. Muallif “Taqrizga yuborish”ni bosadi (draft→in_review; faqat egasi/muharrir).
3. Muharrir 3 mezon bo‘yicha (1–5) baho va qaror yozadi. **Tranzaksiyada:** taqriz INSERT + maqola holati UPDATE; tekshiruv qayta qilinadi (o‘z maqolasiga taqriz taqiqlanadi, “Taqrizda” bo‘lmagan maqolaga taqriz rad etiladi).
4. Qaror `revision` bo‘lsa muallif yangi versiya qo‘shadi (raqam avtomatik oshadi, holat yana in_review).
5. Qaror `accept` → accepted; muharrir/admin “Nashr qilish” → published (published_at yoziladi).
6. Taqiqlanganlar: draftdan to‘g‘ri publishedga o‘tib bo‘lmaydi; published/rejected maqolaga versiya qo‘shilmaydi; bir maqolaga ikki marta “faol” taqriz (holat tekshiruvi tufayli) yozilmaydi.

## 4. MVC orqali bitta so‘rov (§6.4 tartibida)
“Yangi maqola” shakli: `Router` → `ArticleController::store` → rol va CSRF tekshiruvi → `Validator` → `Article::create` (PDO prepared, +v1 versiya) → redirect → View ro‘yxatda yangi yozuvni ko‘rsatadi. View’da SQL yo‘q; Model’da HTML yo‘q.

## 5. Boshqa talablar qanday bajarilgani
- **Interfeys (§5.1):** semantik HTML, 360/768/1280 moslashuvchan; JS: (1) forma validatsiyasi, (2) jonli qidiruv/filtr (serverga ham yuboradi), (3) o‘qish vaqti/so‘zlar soni va taqriz bahosi o‘rtachasini jonli hisoblash.
- **CRUD (§5.4):** maqolalar va yo‘nalishlarda to‘liq (yaratish/ko‘rish/tahrirlash/o‘chirish+arxiv); ro‘yxatda matn qidiruv + yo‘nalish/holat filtrlari + 5 xil saralash (whitelist) + sahifalash.
- **Rollar (§5.5):** admin/editor/author; ro‘yxatdan o‘tishda rol majburan author; har so‘rovda server tekshiruvi va yozuv egaligi (author faqat o‘z maqolasi/taqrizi/fayli).
- **Xavfsizlik (§5.6):** PDO parametr · `htmlspecialchars` + `cleanHtml()` (teglar whitelist, atributlar tozalanadi) · CSRF · parol `password_hash/verify` · sessiya cookie bayroqlari + `session_regenerate_id` · login rate-limit · umumiy xato xabari.
- **Fayllar (§5.7):** JPG/PNG/WEBP ≤2MB, PDF ≤5MB, MP4 ≤20MB; kengaytma+MIME+o‘lcham serverda; tasodifiy nom; `storage/uploads/{image,pdf,video}` (public’dan tashqarida, php bajarilmaydi); almashtirish/o‘chirishda disk+baza sinxron; qidiruv (nom/tavsif); ochishda huquq tekshiruvi.
- **Aloqa (§5.8):** xabar bazaga saqlanadi, `mail()`ga serverdagi `admin_mail`ga yuboriladi, natija (`sent/failed`) qayd etiladi; 10 daqiqada ≤3 xabar (IP).
- **Eksport (§5.9):** maqolalar CSV — joriy qidiruv/filtr/saralashdagi barcha yozuvlar, UTF-8 BOM, `;` ajratgich, sarlavha qatori, formula-inyeksiya himoyasi (`=,+,-,@` bilan boshlanuvchi qiymatga `'` prefiks), parol/token chiqarilmaydi.

## 6. Qabul shartlari (§6.5)
“Muallif qoralamani taqrizga yubora oladi” · “Muharrir tuzatish qarorini yozganda holat o‘zgaradi” · “Muallif yangi versiya qo‘shganda holat in_review ga qaytadi” · “Nashr qilingan maqolaga versiya qo‘shilmaydi (rad)” · “Muallif boshqasining maqolasini tahrirlay olmaydi (403)” · “Taqrizda bo‘lmagan maqolaga ikkinchi taqriz rad etiladi” · “Filtrlangan CSV ekrandagi filtrga teng” · “PHP fayl yuklanishi rad etiladi”. Har birining sinov natijasi `SINOVLAR.md`da.

## 7. Foydalanilgan vositalar
Faqat PHP standart kutubxonasi (PDO, finfo, password_*) — tashqi CSS/JS kutubxonasi ham ishlatilmadi (sof CSS/JS). Versiyalar: PHP 8.x, MySQL 8/MariaDB 10.4+.
