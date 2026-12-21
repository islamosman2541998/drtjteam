# موقع د. طارق جابر — Laravel + لوحة تحكم

نسخة Laravel كاملة من موقع https://drtjteam.com بنفس التصميم والمحتوى والروابط، مع لوحة تحكم عربي/إنجليزي بتتحكم في كل الداتا.

- خطة المشروع وكل اللي اتعمل واتختبر: [PLAN.md](PLAN.md)
- Laravel 13 · PHP 8.3 · MySQL 8.4 · Bootstrap 5.3 · Toastr · SweetAlert2 · TinyMCE · Chart.js · Excel

---

## التشغيل على Laragon (أول مرة)

1. فك الملفات في `C:\laragon\www\drtjteam`.
2. من Laragon: **Menu ← MySQL ← Create database** واكتب `drtjteam`.
3. افتح Terminal من Laragon جوا فولدر المشروع:

```powershell
composer install
```

```powershell
copy .env.example .env
```

4. افتح `.env` وغيّر `ADMIN_EMAIL` و `ADMIN_PASSWORD` لبيانات المدير اللي عايزها.

```powershell
php artisan key:generate
```

```powershell
php artisan migrate --seed
```

5. من Laragon اضغط **Reload** (أو Stop ثم Start All) عشان يشتغل الدومين `http://drtjteam.test`.

- الموقع: `http://drtjteam.test` (عربي) و `http://drtjteam.test/en` (إنجليزي)
- لوحة التحكم: `http://drtjteam.test/admin`

> `migrate --seed` بيحط المحتوى الأصلي للموقع (الصفحات والمقالات والأخبار والأقسام والعلاجات والعيادات والإعدادات). لو عايز تنقل نسخة فيها تعديلاتك من الداش بورد، انقل قاعدة البيانات نفسها (شوف "النقل لسيرفر" تحت).

---

## لوحة التحكم

| القسم | بيتحكم في |
| --- | --- |
| المقالات / الأقسام / الصفحات / الأخبار | المحتوى عربي وإنجليزي + SEO لكل عنصر + معاينة نتيجة جوجل |
| العلاجات / العيادات والمواعيد / خدمات الحجز | أقسام الرئيسية وصفحة اتصل بنا واختيارات فورم الحجز |
| طلبات الحجز | الحالة، الملاحظات الداخلية، مصدر الزيارة والحملة الإعلانية، تصدير Excel |
| التعليقات | موافقة / رفض قبل الظهور |
| القوائم / روابط التواصل | قائمة الهيدر والفوتر، وأماكن ظهور كل أيقونة |
| التحويلات | تحويلات 301/302 للروابط القديمة |
| المستخدمين | مدير (كل حاجة) أو محرر (المحتوى بس) |
| الإعدادات | عام · التواصل · الصفحة الرئيسية (ترتيب وإظهار الأقسام) · شاشة التحميل · صفحة الدخول · SEO وجوجل · الإعلانات والتتبع · الأداء والكاش |

كل جدول فيه بحث وفلاتر وتصدير Excel، والتفعيل والإيقاف بزرار توجل.

**ملاحظات:**
- المحرر بيحافظ على كود التصميم (كلاسات Elementor) زي ما هو، فتعديل النص مش هيبوّظ شكل الصفحة.
- النص الإنجليزي اللي لسه ماتكتبش بيظهر بالعربي لحد ما تترجمه من الداش بورد.
- لتغيير مسار لوحة التحكم (مثلاً `/manage` بدل `/admin`): غيّر `ADMIN_PATH` في `.env`.

---

## الإعلانات والتتبع

من **الإعدادات ← الإعلانات والتتبع** فعّل المنصة وحط الـ ID بتاعها:
Google Analytics 4 · Google Tag Manager · Google Ads (ID + Label) · Meta Pixel · Snapchat · TikTok · X · LinkedIn · Microsoft Clarity · كود مخصص للـ head والـ body.

- الأكواد بتتحط في كل صفحات الموقع (مش الداش بورد).
- نجاح الحجز بيبعت حدث **Lead** لكل المنصات المفعّلة، والضغط على اتصال/واتساب بيبعت حدث **Contact**.
- مصدر الزائر (utm أو gclid / fbclid / ttclid) بيتحفظ ٣٠ يوم ويتسجل مع الحجز.

## الظهور في جوجل

- `sitemap.xml` و `robots.txt` و `feed` و `site.webmanifest` بيتعملوا أوتوماتيك من الداتا.
- كل صفحة فيها title و description و canonical و hreflang و Open Graph و Twitter Card و JSON-LD.
- أكواد التحقق (Google / Bing / Yandex / Pinterest / Facebook) في **الإعدادات ← SEO وجوجل**.
- بعد الرفع: ضيف الموقع في Google Search Console وابعت `https://الدومين/sitemap.xml`.
- توجل **السماح لمحركات البحث بالأرشفة** في إعدادات SEO: اقفله على أي نسخة تجريبية.

## الكاش والأداء

- الصفحات بتتخزن للزوار وبتتمسح أوتوماتيك مع أي تعديل (الهيدر `X-Page-Cache: HIT` بيأكد ده).
- في **الإعدادات ← الأداء والكاش**: "مسح كل الكاش" لو تعديل ماظهرش، و"تسريع للإنتاج" بعد الرفع، و"تجهيز كاش الصفحات".
- `public/.htaccess` فيه ضغط الملفات وكاش المتصفح وحماية الملفات المخفية.

---

## النقل لسيرفر حقيقي

الباكدج الجاهزة ودليل الرفع خطوة بخطوة في `C:\laragon\www\drtjteam-deploy`:

- `drtjteam-server.zip`: ملفات الموقع من غير ملفات التطوير
- `drtjteam-database.sql`: قاعدة البيانات، متوافقة مع MariaDB اللي على السيرفر الحالي
- `server.env`: إعدادات الإنتاج، بيتغير اسمه لـ `.env` وتتحط فيه بيانات القاعدة
- `DEPLOY-GUIDE.md`: الخطوات والتأكد والرجوع للووردبريس لو احتجت

**عشان تعمل نسخة جديدة من قاعدة البيانات بعد أي تعديل محلي** (من غير صيغ MySQL 8 اللي MariaDB مابيفهمهاش):

```powershell
C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqldump.exe -u root --default-character-set=utf8mb4 --single-transaction --skip-tz-utc --set-gtid-purged=OFF --no-tablespaces --column-statistics=0 --hex-blob --skip-add-locks --add-drop-table drtjteam --result-file=drtjteam-database.sql
```

**إزاي الموقع بيطابق اللايف:**
- كل الروابط زي الووردبريس بالظبط: `https` من غير `www` وبشرطة `/` في الآخر. أي شكل تاني بيتحول له بتحويل 301 واحد (`app/Http/Middleware/CanonicalUrl.php`).
- `?p=ID` و `?page_id=ID` بيتحولوا لصفحتهم، وكذلك روابط `wp-content/uploads` و `*-sitemap.xml` و `feed/` القديمة (`LegacyController`).
- التوقيت توقيت السعودية (`APP_TIMEZONE=Asia/Riyadh`) زي إعداد الووردبريس.
- أكواد التتبع بتشتغل طول ما "تفعيل التتبع والإعلانات" شغال في إعدادات الإعلانات، على أي نسخة من الموقع. اقفله على النسخة المحلية أو التجريبية عشان زياراتها ماتتحسبش في Analytics.
- لو الموقع ورا Cloudflare أو proxy وظهر "too many redirects": `TRUSTED_PROXIES=*` في `.env`.

بعد الرفع، الصفحة الرئيسية للوحة التحكم فيها **فحص صحة الموقع** بيقولك لو في حاجة ناقصة (https، الفهرسة، التتبع، الكاش، وضع التطوير).

## ملفات مهمة

| المسار | إيه هو |
| --- | --- |
| `routes/web.php` · `routes/admin.php` | روابط الموقع والداش بورد |
| `app/Http/Controllers/Admin/CrudController.php` | الأساس المشترك لكل جداول الداش بورد |
| `app/Http/Controllers/Admin/SettingsController.php` | كل تابات وحقول الإعدادات |
| `resources/views/front` | قوالب الموقع (نفس HTML الأصلي) |
| `resources/views/admin` | قوالب لوحة التحكم |
| `public/assets` | ملفات التصميم الأصلية + `site.css` و `site.js` (الإضافات) |
| `lang/ar` · `lang/en` | نصوص الموقع والداش بورد |
| `database/data` | المحتوى الأصلي اللي السيدرز بتحطه |
