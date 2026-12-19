# Sinov bayonnomasi (§7 jadvali asosida)
Har bir sinov lokal serverda avtomatik HTTP testlari bilan bajarildi — avval SQLite demo rejimda, keyin **real MariaDB 10.11.14 (MySQL rejimi)** da takrorlandi: 27/27 asosiy test + fayl testlari MySQLda ham o‘tdi. Import tekshiruvi: `schema.sql`/`seed.sql` xatosiz import qilindi (22 maqola, 29 versiya, 18 taqriz). “Dalil” — kuzatilgan javob/holat.

| № | Yo‘nalish | Sinov | Kutilgan | Haqiqiy natija |
|---|---|---|---|---|
| 1 | CRUD | Maqola yaratish (muallif) | Qoralama + v1, maqola sahifasiga o‘tish | ✅ yaratildi, `/maqola/23`, holat Qoralama |
| 2 | CRUD | Yo‘nalish yaratish/tahrirlash/o‘chirish | Ro‘yxatda aks etadi | ✅ yaratildi; maqolasi bor yo‘nalish o‘chirilmaydi |
| 3 | Validatsiya | Qisqa sarlavha/annotatsiya/matn | Xato ko‘rsatiladi, yozuv saqlanmaydi | ✅ server xatolari qaytadi |
| 4 | Qidiruv | Matn (“Quyosh”), 2 filtr, saralash, 2-sahifa, bo‘sh natija | Mos yozuvlar / “topilmadi” xabari | ✅ barchasi ishladi |
| 5 | Kirish/chiqish | Noto‘g‘ri parol | Umumiy xato, kirish rad | ✅ “Email yoki parol noto‘g‘ri” |
| 6 | Rollar | Muallifdan admin sahifasi (`/boshqaruv/foydalanuvchilar`) | 403 | ✅ 403 |
| 7 | Rol | Muallifdan taqriz formasi | 403 | ✅ 403 |
| 8 | Egalik | Muallif boshqasining maqolasini tahrirlash (ID=2) | 403, ma’lumot o‘zgarmaydi | ✅ 403 |
| 9 | Xavfsizlik | CSRF tokensiz POST holat o‘zgartirish | 419, amal bajarilmaydi | ✅ 419 |
| 10 | Xavfsizlik | Sarlavhaga `<script>alert(1)</script>` | Matn sifatida, bajarilmasdan | ✅ ekranlanan (raw script yo‘q) |
| 11 | Xavfsizlik | Admin o‘zidan adminlikni olishga urinish | Rad etiladi | ✅ xabar bilan rad |
| 12 | Fayllar | PNG yuklash (≤2MB) | Saqlanadi, yozuvga bog‘lanadi | ✅ |
| 13 | Fayllar | PDF yuklash (≤5MB) | Saqlanadi | ✅ |
| 14 | Fayllar | MP4 yuklash (≤20MB) | Saqlanadi | ✅ |
| 15 | Fayllar | `.php` fayl yuklash | Rad etiladi | ✅ ro‘yxatga tushmadi |
| 16 | Fayllar | 2.5 MB PNG | Rad etiladi | ✅ |
| 17 | Fayl holati | Faylni ochish (egasi) | 200, to‘g‘ri MIME | ✅ |
| 18 | Pochta (aloqa) | Aloqa xabari yuborish | Bazada saqlanadi, boshqaruvda ko‘rinadi | ✅ (mail_status=`failed` qayd etildi — lokal SMTP yo‘q, xabar yo‘qolmadi) |
| 19 | Eksport | Filtrli (`q=Quyosh`) CSV | Faqat mos yozuvlar + sarlavhalar | ✅ |
| 20 | Eksport | Mehmon eksport so‘rovi | Kirishga yo‘naltiriladi | ✅ 302 |
| 21 | Asosiy jarayon | draft→in_review→revision taqrizi→v2→accept→published | Har bosqichda holat/badge yangilanadi | ✅ to‘liq zanjir o‘tdi |
| 22 | Asosiy jarayon | Taqrizda bo‘lmagan maqolaga 2-taqriz | Rad etiladi | ✅ |
| 23 | Asosiy jarayon | Nashr qilingandan keyin versiya qo‘shish | Rad etiladi | ✅ v3 yaratilmadi |
| 24 | Asosiy jarayon | draftdan to‘g‘ri publishedga o‘tish | Rad etiladi | ✅ holat o‘zgarmadi |
| 25 | Interfeys | 360/768/1280 kenglik, klaviatura | Moslashuvchan, fokus ko‘rinadi | ✅ CSS breakpointlar |
| 26 | Ro‘yxatdan o‘tish | Yangi hisob, rol tekshiruvi | Faqat `author` roli | ✅ dashboard “Muallif” ko‘rsatdi |
| 27 | MySQL import | `schema.sql` + `seed.sql` (MariaDB 10.11) | Xatosiz import, 22/29/18 yozuv | ✅ exit 0 (emoji default uchun `SET NAMES utf8mb4` qo‘shildi) |
| 28 | MySQL FK | Mavjud bo‘lmagan `category_id=999` bilan maqola | ERROR 1452, yozuv qo‘shilmaydi | ✅ rad etildi |
| 29 | MySQL UNIQUE | Takror slug; takror (article,version) | ERROR 1062 | ✅ rad etildi |
| 30 | MySQL CHECK | Taqriz bahosi 9 (1–5 oralig‘idan tashqarida) | ERROR 4025 | ✅ rad etildi |
| 31 | MySQL rejimi | To‘liq e2e (kirish/taqriz/nashr/fayl/eksport) | SQLite bilan bir xil natija | ✅ 27/27 + fayl testlari (dialekt `ATTR_DRIVER_NAME` orqali ajratildi) |
| 32 | Tranzaksiya | `create()`: versions INSERTni trigger bilan ataylab yiqitish | Maqola ham yozilmaydi (rollback), izchillik buzilmaydi | ✅ Istisno ushlandi, yetim maqola qolmadi (0 ta) |
| 33 | Arxivlash | v2 (versiyalar tarixi) li maqolani o‘chirish; tarixsiz (faqat v1) maqolani o‘chirish | Tarixli → `archived`; tarixsiz → jismonan o‘chiriladi | ✅ Ikkalasi ham kutilgandek (404 / Arxivlandi badge) |
| 34 | Holat tekshiruvi (model) | draft→published va in_review→published to‘g‘ridan-to‘g‘ri urinish | Model `DomainException`, holat o‘zgarmaydi | ✅ `setStatus()` ichida `canTransition()` majburiy tekshiriladi |
