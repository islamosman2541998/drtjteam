# خطة مشروع موقع د. طارق جابر — Laravel MVC + لوحة تحكم

> ملف الخطة الرئيسي. كل خطوة بتتعلّم ✅ لما تخلص وتتختبر.
> **الحالة (2026-12-20): كل البنود خلصت واتختبرت في المتصفح.** نتايج الاختبار في القسم ٨.
> المصدر: الواجهة الثابتة في `C:\laragon\www\drtjteam-frontend` (نسخة من https://drtjteam.com/).
> المشروع: `C:\laragon\www\drtjteam` ← يفتح على `http://drtjteam.test` بعد Reload في Laragon.

---

## 0) القواعد الثابتة

1. **التصميم زي ما هو بالظبط**: نفس HTML ونفس كلاسات Elementor/Phlox ونفس ملفات CSS/JS والصور والخطوط (`public/assets`). أي تعديل تصميم بيكون في ملف منفصل `public/assets/site.css` فقط.
2. **الاستثناء الوحيد**: شاشة التحميل (اللوجو + الشعاع/البروجرس بار) تتعمل بتصميم جديد أحسن، وتتحكم فيها من الداش بورد.
3. **نفس الداتا والصور**: كل المحتوى الحالي (١٥ صفحة، ٤٢ مقال، الأخبار، الأقسام، العلاجات، العيادات، السوشيال) يتنقل لقاعدة البيانات بالسيدرز.
4. **نفس الروابط القديمة** عشان جوجل: `/الفتق-الإربي`، `/about-us`، `/category/اقسام/bariatric-surgery`، `/author/drgaber`، `/2023/02`… العربي بدون بادئة، والإنجليزي تحت `/en/...`.
5. كل حاجة قابلة للتفعيل/الإيقاف **بزرار توجل** (Ajax + توستر).
6. كل الجداول في الداش بورد فيها **بحث + فلاتر + تصدير Excel**.
7. التنبيهات: **Toastr** للإشعارات و**SweetAlert2** للتأكيد والتحذير (الحذف، مسح الكاش…).

---

## 1) التقنيات

| الجزء | الاختيار |
| --- | --- |
| Backend | Laravel (آخر إصدار) + PHP 8.3 + MySQL 8.4 (Laragon) |
| الترجمة | `spatie/laravel-translatable` (حقول JSON: ar / en) + ملفات `lang/ar` و `lang/en` |
| Excel | `maatwebsite/excel` |
| الداش بورد | Blade + Bootstrap 5.3 (RTL/LTR) + Bootstrap Icons + خط Cairo |
| التنبيهات | Toastr + SweetAlert2 |
| المحرر | TinyMCE (self-hosted، فيه Code view عشان HTML بتاع Elementor) |
| الرسوم البيانية | Chart.js (إحصائيات الحجوزات) |
| الرفع | قرص `uploads` في `public/uploads` (بدون symlink عشان ويندوز) |

---

## 2) قاعدة البيانات (Migrations + Models)

| الجدول | أهم الحقول |
| --- | --- |
| `users` | name, email, password, role (admin/editor), is_active, last_login_at |
| `settings` | key, value (json), group — كاش دائم ويتمسح عند الحفظ |
| `categories` | name(t), slug, parent_id, description(t), image, sort, is_active, meta(t) |
| `posts` | wp_id, title(t), slug, excerpt(t), content(t), featured_image, style_key, author_id, published_at, is_active, views, meta_title(t), meta_description(t), meta_keywords(t), og_image, noindex |
| `category_post` | pivot |
| `pages` | wp_id, title(t), slug, template, style_key, content(t), banner_image, category_id, file (PDF الكتاب), is_active, show_in_sitemap, SEO fields |
| `news` | wp_id, title(t), slug, image, content(t), published_at, is_active, show_on_home, sort, SEO fields |
| `treatments` | icon, icon_hover, title(t), description(t), sort, is_active |
| `clinics` | type (hospital / hotline), name(t), day(t), hours(t), note(t), map_url, app_url, phone, phone_label(t), sort, is_active |
| `services` | name(t), sort, is_active (اختيارات فورم الحجز) |
| `appointments` | name, email, phone, service_id, message, status, admin_notes, locale, source_url, utm_*, ip, user_agent |
| `comments` | post_id, name, email, website, body, is_approved, ip |
| `menu_items` | location (header/footer), label(t), url, page_id, sort, is_active, new_tab |
| `social_links` | platform, url, icon, in_header, in_footer, in_doctor, in_treatments, in_booking, sort, is_active |
| `redirects` | from_path, to_url, code (301/302), hits, is_active |

**Templates للصفحات**: `default` (محتوى HTML)، `contact` (قسم الحجز من الداتا)، `news` (شبكة الأخبار)، `topics` (شبكة الأقسام)، `category` (مقالات قسم معين)، `book` (الكتاب التفاعلي PDF).

---

## 3) الموقع (Front)

- [x] Layout Blade واحد بنفس `layout.html` + partials: header / footer / panels / scripts / preloader / styles.
- [x] `style_key` لكل صفحة ومقال يحدد ملفات CSS بتاعتها (نفس `src/partials/styles/*`).
- [x] الرئيسية: ٧ أقسام (Hero، الدكتور، العلاجات، قصة عبدالله، المواضيع، الأخبار، الحجز) كلها من الداتا، وكل قسم ليه توجل إظهار.
- [x] المقال: العنوان، التاريخ، الكاتب، المحتوى، السابق/التالي، التعليقات (تتحفظ وتستنى موافقة)، أزرار مشاركة.
- [x] الأرشيف: تصنيف، كاتب، شهر، يوم + ترقيم صفحات + السايدبار (بحث، Find Us، التقويم).
- [x] البحث: `/search?s=` من قاعدة البيانات (يدعم `/?s=` القديم).
- [x] فورم الحجز: Ajax + تحقق على السيرفر + Honeypot + Rate limit + توستر + أحداث تحويل للبكسلات.
- [x] مصدر الزيارة (utm_source / medium / campaign أو gclid / fbclid / ttclid) بيتحفظ ٣٠ يوم في المتصفح، فالحجز بيتنسب للإعلان الصح حتى لو الزائر حجز من صفحة تانية بعدين.
- [x] عربي/إنجليزي: `dir` و `lang` وكلاس `rtl` وملفات CSS الخاصة بالاتجاه + زرار تبديل اللغة. النص الإنجليزي اللي مش متكتب بيرجع للعربي.
- [x] شاشة تحميل جديدة: لوجو + حلقة متحركة + شعاع متدرّج أعلى الصفحة، الألوان واللوجو من الإعدادات.

---

## 4) لوحة التحكم (`/admin`)

- [x] صفحة دخول بإعدادات: لوجو، خلفية، عنوان وترحيب (عربي/إنجليزي)، لون أساسي، تذكرني، عدد المحاولات ومدة الحظر.
- [x] الرئيسية: كروت إحصائيات + رسم الحجوزات آخر ٣٠ يوم + آخر الحجوزات والتعليقات.
- [x] CRUD كامل (بحث + فلاتر + Excel + توجل + حذف بتأكيد): المقالات، الأقسام، الصفحات، الأخبار، العلاجات، العيادات، الخدمات، الحجوزات، التعليقات، القوائم، السوشيال، التحويلات، المستخدمين.
- [x] إعدادات مقسمة تابات: عام، التواصل، الرئيسية (أقسام + توجلات)، شاشة التحميل، صفحة الدخول، SEO، الإعلانات والتتبع، الأداء والكاش.
- [x] واجهة الداش بورد نفسها عربي/إنجليزي.
- [x] صلاحيات: admin (كل حاجة) / editor (المحتوى بس).

---

## 5) SEO والظهور في جوجل

- [x] لكل صفحة/مقال/قسم/خبر: Meta title, description, keywords, OG image, noindex — مع معاينة نتيجة جوجل وعدّاد حروف في الداش بورد.
- [x] الوصف التلقائي في النسخة الإنجليزي مايستخدمش نص عربي: لو مفيش ترجمة بياخد الوصف الإنجليزي العام للموقع.
- [x] `<title>`، description، canonical، `hreflang` (ar / en / x-default)، robots meta.
- [x] Open Graph كامل (title, description, image + أبعادها, url, type, locale, site_name, article:*) + Twitter Card `summary_large_image` → المشاركة على واتساب/فيسبوك/X/لينكدإن/تيليجرام تطلع بصورة وعنوان.
- [x] JSON-LD: `WebSite` + `SearchAction`، `Physician`/`MedicalBusiness` (العنوان، التليفون، sameAs)، `BreadcrumbList`، `MedicalWebPage`/`Article`.
- [x] `sitemap.xml` (index) → pages / posts / categories / news مع `lastmod` و hreflang والصور.
- [x] `robots.txt` ديناميكي من الإعدادات + سطر Sitemap. مسار الداش بورد **مش مكتوب فيه عن قصد** (عشان مايتعرفش)، وبدل كده كل صفحات الداش بورد بترجع هيدر `X-Robots-Tag: noindex, nofollow`.
- [x] RSS `/feed`، `site.webmanifest`، favicons، theme-color.
- [x] أكواد التحقق: Google Search Console، Bing، Yandex، Pinterest، Facebook domain.
- [x] توجل "منع الفهرسة لكل الموقع" للنسخة التجريبية.
- [x] جدول التحويلات 301 للروابط القديمة.

## 6) الإعلانات والتتبع (كل واحد بتوجل)

Google Analytics 4، Google Tag Manager، Google Ads (Conversion ID + Label)، Meta Pixel، Snapchat Pixel، TikTok Pixel، X (Twitter) Pixel، LinkedIn Insight، Microsoft Clarity + كود مخصص للـ head والـ body.
- [x] الأكواد تتحقن في كل صفحات الموقع (مش الداش بورد).
- [x] حدث **Lead** عند نجاح الحجز لكل المنصات المفعّلة + حدث **Contact** عند الضغط على اتصال/واتساب.
- [x] التحقق: فحص HTML الصفحات + طلبات الشبكة في المتصفح.

## 7) الأداء والكاش

- [x] كاش الإعدادات والقوائم والسوشيال (يتمسح أوتوماتيك عند أي تعديل).
- [x] Full-page cache للزوار (توجل + مدة) ويتمسح عند أي تعديل في المحتوى.
- [x] زرار "مسح الكاش" و"تحسين (optimize)" في الداش بورد.
- [x] `.htaccess`: ضغط gzip + Cache-Control سنة للأصول الثابتة.
- [x] `loading="lazy"` و `decoding="async"` للصور. (`preconnect` مش محتاجينه: كل الخطوط والملفات محلية على نفس الدومين، والخريطة بتتحمل lazy.)
- [x] Eager loading في كل الاستعلامات (من غير N+1) + فهارس على slug و published_at.

## 8) الاختبار

- [x] كل صفحات الموقع ترجع 200 وتتقارن بصريًا بالنسخة الثابتة.
- [x] الحجز يتسجل ويظهر في الداش بورد + توستر + حدث البكسل.
- [x] CRUD + توجل + Excel + فلاتر لكل جدول.
- [x] sitemap.xml و robots.txt والـ meta والـ JSON-LD صالحين.
- [x] الإنجليزي: الاتجاه والقوائم والروابط.

**نتايج آخر اختبار:**
- المقارنة البصرية بالنسخة الثابتة (مواضع كل عنصر `data-id`): الرئيسية، من نحن، اتصل بنا، المواضيع الطبية، الأخبار، قصة عبدالله، الشروط، الخصوصية، الإرشادات، أرشيف قسم، مقال — **مطابقة**. صفحة جراحة السمنة فيها فرق سطر واحد في ارتفاع ملخص مقال.
- حفظ صفحة "من نحن" من الداش بورد ورجوعها مطابقة 100% (المحرر بيحافظ على كلاسات Elementor).
- إضافة مقال جديد ← ظهر في العربي والإنجليزي بالـ SEO بتاعه ← اتحذف بتأكيد SweetAlert2.
- الحجز: توستر + ظهر في الداش بورد بالمصدر والحملة + حدث Lead وصل لـ Google Ads و GA4 و Meta و TikTok (بأرقام تجريبية اتمسحت بعدها).
- تصدير Excel: عربي، من اليمين للشمال، صف عناوين ثابت وفلاتر.
- كاش الصفحات: أول طلب `MISS` وبعده `HIT`.

## 9) التشغيل

```
cd C:\laragon\www\drtjteam
composer install
copy .env.example .env   (DB_DATABASE=drtjteam)
php artisan key:generate
php artisan migrate --seed
php artisan optimize
```
الدخول: `/admin/login` — إيميل وباسورد المدير الأول بيتاخدوا من `ADMIN_EMAIL` و `ADMIN_PASSWORD` في ملف `.env` وقت `migrate --seed` (غيّر الباسورد من صفحة الملف الشخصي بعد أول دخول). مسار الداش بورد نفسه ممكن يتغير من `ADMIN_PATH` في `.env`.

التفاصيل الكاملة للتشغيل والنقل لسيرفر في `README.md`.

---

## 10) المطابقة مع قاعدة بيانات الموقع اللايف (2026-12-20)

اتعمل import لنسخة `drtjteam_mainsite.sql` في قاعدة منفصلة `drtjteam_live` للمقارنة بس، وقاعدة المشروع ماتلمستش غير بالتعديلات اللي تحت.

**اتطابق:**
- [x] الـ 42 مقال: العنوان، النص، التاريخ، الصورة البارزة، الأقسام.
- [x] الـ 14 صفحة (الرئيسية بتتبني من الداتا). صفحات الأقسام والأخبار واتصل بنا والمواضيع الطبية على اللايف عبارة عن ويدجتس بتعرض داتا، والجديد بيبني نفس الحاجة من الداتا.
- [x] الأقسام الستة وترتيبها، والقوائم (الهيدر والفوتر)، والكاتب drGaber، وملف PDF قصة عبدالله (نفس الحجم بالبايت).
- [x] كل روابط اللايف بتفتح: المقالات، الصفحات، `?p=ID`، الأقسام، الكاتب، الأرشيف الشهري.

**اتنقل من اللايف:**
- [x] Google Analytics 4: `G-BZ12W73D5K` (كان في MonsterInsights وكود الهيدر).
- [x] كود تحقق Google Search Console و Yandex.
- [x] إيميل إشعار الحجز `info@drtjteam.com` (نفس اللي Contact Form 7 كان بيبعتله).
- [x] تاريخ الخبرين بالظبط زي اللايف.
- [x] مقال 588 في قسم "غير مصنف" زي اللايف (كان في السيدر رقم القسم بدل اسمه).
- [x] الخمس تعليقات اللي مستنية موافقة (٤ منهم شكلهم سبام).

**اتصلح/اتضاف:**
- [x] تحويل 301 لروابط الصور القديمة `/wp-content/uploads/...` ← `/assets/media/...` (جوجل صور وروابط الواتساب القديمة).
- [x] تحويل sitemaps بتاعة AIOSEO (`post-sitemap.xml`، `page-sitemap.xml`، `category-sitemap.xml`) للجديدة، وكل روابط `/feed` القديمة.
- [x] أكواد التتبع بتشتغل على الموقع الحقيقي بس (`APP_ENV=production`) عشان زيارات النسخة المحلية ماتتحسبش في Analytics، ومعاها توجل لتجربتها محلياً.

**ماتنقلش عن قصد:**
- عناوين SEO المخصصة في AIOSEO: معظم الصفحات على اللايف عنوانها "د. طارق جابر" بس، و5 مقالات عنوانها نفس جملة التعريف بالدكتور. ده تكرار بيضر في جوجل، فالجديد بيستخدم عنوان كل صفحة.
- كود تحقق Bing على اللايف هو نفس كود جوجل (غلط)، فاتساب فاضي.
- 3 مقالات فاضية (587، 589، 590) بنفس روابط صفحات الأقسام، يعني على اللايف نفسه مابتفتحش.
- قائمة "Top Header" مش ظاهرة في أي صفحة على اللايف.
- نص "Find Us" في السايدبار نص تجريبي من القالب (عنوان في نيويورك) على اللايف كمان.

## 11) الرفع على السيرفر بنفس سلوك اللايف (2026-12-20)
- [x] الروابط زي الووردبريس: https، من غير www، وبشرطة في الآخر، في تحويل 301 واحد (`CanonicalUrl`). الـ canonical و og:url و hreflang والسايت ماب كلها بالشرطة.
- [x] `?p=ID` و `?page_id=ID` يحوّلوا لصفحتهم. روابط `wp-content/uploads` و `*-sitemap.xml` و `/feed` و `sitemap.rss` القديمة ليها تحويلات.
- [x] الحروف العربي في عناوين التحويل بتتبعت encoded.
- [x] التوقيت Asia/Riyadh زي `gmt_offset=3` في الووردبريس.
- [x] التتبع على الإنتاج بس (`tracking_active()`)، مع زرار لتشغيله محلياً.
- [x] التوافق مع MariaDB (السيرفر 10.5): البحث والترتيب في الداش بورد بقوا بـ `CONVERT(... USING utf8mb4)`. اتجرب كله على MariaDB 10.4: 19/19.
- [x] الحفظ من الداش بورد مابيغيرش المحتوى: الثواني في تاريخ النشر بتفضل زي ما هي، والترجمات الفاضية بتتحفظ NULL.
- [x] `TRUSTED_PROXIES` اختياري لو فيه Cloudflare أو proxy.
- [x] باكدج `drtjteam-deploy/`: zip للسيرفر + قاعدة بيانات + `server.env` + `DEPLOY-GUIDE.md`.
- [x] بروفة رفع: فك الـ zip كأنه سيرفر، إنتاج، على MariaDB: 126/126 صفحة، 130 صفحة اتزحف عليها من غير روابط مكسورة، كل قواعد الروابط شغالة.
