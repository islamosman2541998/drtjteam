<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Clinic;
use App\Models\MenuItem;
use App\Models\News;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use App\Models\SocialLink;
use App\Models\Treatment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Imports the content of the original site (database/data/*.json, made by tools/extract-frontend.mjs). */
class ContentSeeder extends Seeder
{
    protected const POST_TITLES_EN = [
        'internal-hernia' => 'Internal Hernia',
        'مشاكل-السمنة-الصحية' => 'Tummy Tuck or Gastric Sleeve?',
        'جدار-الامعاء' => 'Hunger and Satiety',
        'اصلاح-الفتق-و-جراحة-السمنة' => 'Hernia Repair and Bariatric Surgery',
        'إصلاح-الفتق-الإربي' => 'Inguinal Hernia Repair',
        'الفتق-الإربي' => 'Inguinal Hernia',
        'hernia-surgery-and-abdominal-repair' => 'Hernia Surgery and Abdominal Wall Repair',
        'داء-الرتوج-القولونية' => 'Colonic Diverticular Disease',
        'الفتق-الرياضي' => 'Sports Hernia',
        'زائدة-ميكل' => "Meckel's Diverticulum",
        'الغث-و-السمين' => 'The Good and the Bad',
        'الزائدة-الدودية' => 'The Appendix',
        'انسداد-الأمعاء' => 'Intestinal Obstruction',
        'التهاب-البنكرياس' => 'Pancreatitis',
        'استئصال-العقد-اللمفاوية' => 'Lymph Node Removal',
        'التهاب-الكبد' => 'Hepatitis',
        'العمليات-المعقدة' => 'Complex Surgeries',
        'حصوات-القناة-الصفراء' => 'Bile Duct Stones',
        'العلاج-المناعي' => 'Immunotherapy',
        'علاج-السمنة-بالأشعة-التداخلية' => 'Treating Obesity with Interventional Radiology',
        'الجراحة-و-فقر-الدم-المنجلي' => 'Surgery and Sickle Cell Anemia',
        'قليك-دليلك-في-اختيار-طبيبك' => 'Let Your Heart Guide You in Choosing Your Doctor',
        'ما-نريد-و-ما-يمكننا-الحصول-عليه' => 'What We Want and What We Can Get',
        'اختيار-طبيبك-2' => 'Choosing Your Doctor 2!',
        'اختيار-طبيبك-البداية' => 'Choosing Your Doctor: The Beginning!',
        'كيفية-اختيار-الطبيب' => 'How to Choose a Doctor',
        'تغير-المسار' => 'Gastric Bypass',
        'كيف-يعالج-الفتق-الناتج-عن-عمليات-الجرا' => 'How Is an Incisional Hernia Treated?',
        'ارتجاع-المريء' => 'Acid Reflux (GERD)',
        'الأدوية-المستخدمة-لإنقاص-الوزن' => 'Weight Loss Medications',
        'لكل-داء-دواء' => 'A Cure for Every Disease',
        'إكسير-الرشاقة' => 'The Elixir of Slimness',
        'الدواء-السحري' => 'The Magic Drug',
        'العلاج-الجراحي-لمرض-السكر' => 'Surgical Treatment of Diabetes',
        'الطحال' => 'The Spleen',
        'جراحة-السكر' => 'Diabetes Surgery',
        'لغة-العيون' => 'The Language of the Eyes',
        'كيفية-اختيار-عملية-انقاص-الوزن؟' => 'How to Choose a Weight Loss Surgery?',
        'طرق-جراحة-السمنة' => 'Types of Bariatric Surgery',
        'العمليات-الجراحية-في-رمضان' => 'Surgery During Ramadan',
        'الفتق-الفرجة-الحجابية' => 'Hiatal Hernia',
        'استئصال-للمرارة' => 'Gallbladder Removal',
    ];

    protected const PAGE_TITLES_EN = [
        'general-medical-topics' => 'General Medical Topics',
        'endoscopic-surgery' => 'Endoscopic Surgery',
        'bariatric-surgery' => 'Bariatric Surgery',
        'news' => 'News',
        'about-us' => 'About Us',
        'medical-topics' => 'Medical Topics',
        'hernia-surgery' => 'Hernia Surgery and Abdominal Wall Repair',
        'contact-us' => 'Contact Us',
        'الارشادات' => 'Guidelines',
        'abdallah-story' => "Abdallah's Story",
        'terms' => 'Terms',
        'privacy-policy' => 'Privacy Policy',
    ];

    protected const NEWS_SLUGS = ['الاعتماد-الدولي-جراحة-الفتق-و-ترميم-جد', 'استضاف-نادي-جدة-لجراحة-الفتق-الجراح-ال'];

    public function run(): void
    {
        $author = User::firstOrCreate(['username' => 'drgaber'], [
            'name' => 'drGaber', 'email' => 'drgaber@drtjteam.local', 'password' => Str::random(40), 'role' => 'editor', 'is_active' => false,
        ]);

        $categories = $this->categories();
        $pages = $this->pages($categories);
        $this->news();
        $this->posts($author, $categories);
        $this->homeData();
        $this->menus($pages);
    }

    protected function json(string $name): array
    {
        return json_decode(file_get_contents(database_path("data/{$name}.json")), true);
    }

    protected function categories(): array
    {
        $parent = Category::updateOrCreate(['slug' => 'اقسام'], ['name' => ['ar' => 'اقسام', 'en' => 'Departments'], 'show_in_topics' => false, 'sort' => 0]);
        $uncategorized = Category::updateOrCreate(['slug' => 'غير-مصنف'], ['name' => ['ar' => 'غير مصنف', 'en' => 'Uncategorized'], 'show_in_topics' => false, 'sort' => 99]);
        $items = [
            ['bariatric-surgery', 'جراحة السمنة', 'Bariatric Surgery', 'assets/media/2023/02/new-2.png'],
            ['hernia-surgery-and-abdominal-repair', 'جراحة الفتق و ترميم البطن', 'Hernia Surgery and Abdominal Wall Repair', 'assets/media/2023/02/new-3.png'],
            ['endoscopic-surgery', 'جراحة المناظير', 'Endoscopic Surgery', 'assets/media/2023/02/new.png'],
            ['general-medical-topics', 'مواضيع طبية عامة', 'General Medical Topics', 'assets/media/2023/02/new-4.png'],
        ];
        $map = ['غير-مصنف' => $uncategorized];
        foreach ($items as $i => [$slug, $ar, $en, $image]) {
            $map[$slug] = Category::updateOrCreate(['slug' => $slug], [
                'parent_id' => $parent->id, 'name' => ['ar' => $ar, 'en' => $en], 'image' => $image, 'sort' => $i + 1, 'show_in_topics' => true,
            ]);
        }

        return $map;
    }

    protected function pages(array $categories): array
    {
        $templates = [
            'contact-us' => 'contact', 'news' => 'news', 'medical-topics' => 'topics', 'abdallah-story' => 'book',
            'bariatric-surgery' => 'category', 'hernia-surgery' => 'category', 'endoscopic-surgery' => 'category', 'general-medical-topics' => 'category',
        ];
        $categoryOf = [
            'bariatric-surgery' => 'bariatric-surgery', 'hernia-surgery' => 'hernia-surgery-and-abdominal-repair',
            'endoscopic-surgery' => 'endoscopic-surgery', 'general-medical-topics' => 'general-medical-topics',
        ];
        $result = [];
        foreach ($this->json('pages') as $i => $p) {
            if (in_array($p['slug'], self::NEWS_SLUGS, true)) {
                continue;
            }
            $template = $templates[$p['slug']] ?? 'default';
            $en = self::PAGE_TITLES_EN[$p['slug']] ?? null;
            $page = Page::updateOrCreate(['slug' => $p['slug']], [
                'wp_id' => $p['wp_id'],
                'title' => array_filter(['ar' => $p['title'], 'en' => $en]),
                'heading' => array_filter(['ar' => $p['heading'], 'en' => $en]),
                'template' => $template,
                'style_key' => $p['style_key'],
                'body_class' => $p['body_class'],
                // Dynamic templates render their own content from the database.
                'content' => in_array($template, ['default'], true) ? ['ar' => $p['content']] : null,
                'banner_image' => ltrim($p['banner'], '/') ?: null,
                'category_id' => isset($categoryOf[$p['slug']]) ? $categories[$categoryOf[$p['slug']]]->id : null,
                'layout' => $template === 'category' ? ['ids' => $p['ids'], 'cols' => $p['cols'], 'meta' => $p['slug'] === 'bariatric-surgery'] : null,
                'file' => $template === 'book' ? 'assets/media/abdallah-story.pdf' : null,
                'file_thumb' => $template === 'book' ? 'assets/media/2022/10/Untitled.png' : null,
                'meta_description' => $p['description'] ? ['ar' => $p['description']] : null,
                'sort' => $i,
            ]);
            $result[$p['slug']] = $page;
            if (isset($categoryOf[$p['slug']])) {
                $categories[$categoryOf[$p['slug']]]->update(['landing_page_id' => $page->id]);
            }
        }

        return $result;
    }

    protected function news(): void
    {
        $meta = [
            self::NEWS_SLUGS[0] => ['International Accreditation in Hernia Surgery and Abdominal Wall Reconstruction', 'assets/media/2025/03/IMG-20250326-WA0011.jpg', null, '2025-03-26 13:24:59'],
            self::NEWS_SLUGS[1] => ['Jeddah Hernia Club Hosts the Renowned Spanish Surgeon Miguel Ureña', 'assets/media/2025/03/IMG-20250326-WA0013.jpg', 'assets/media/2025/03/IMG-20250326-WA0016-300x300.jpg', '2025-03-26 13:21:07'],
        ];
        foreach ($this->json('pages') as $p) {
            if (! isset($meta[$p['slug']])) {
                continue;
            }
            [$en, $image, $homeImage, $date] = $meta[$p['slug']];
            News::updateOrCreate(['slug' => $p['slug']], [
                'wp_id' => $p['wp_id'],
                'title' => ['ar' => $p['heading'], 'en' => $en],
                'image' => $image,
                'home_image' => $homeImage,
                'content' => ['ar' => $p['content']],
                'style_key' => $p['style_key'],
                'body_class' => $p['body_class'],
                'published_at' => $date,
                'show_on_home' => true,
                'sort' => array_search($p['slug'], self::NEWS_SLUGS, true),
            ]);
        }
    }

    protected function posts(User $author, array $categories): void
    {
        foreach ($this->json('posts') as $p) {
            $post = Post::updateOrCreate(['slug' => $p['slug']], [
                'wp_id' => $p['wp_id'],
                'author_id' => $author->id,
                'title' => array_filter(['ar' => $p['title'], 'en' => self::POST_TITLES_EN[$p['slug']] ?? null]),
                'content' => ['ar' => $p['content']],
                'featured_image' => $p['featured_image'] ? ltrim($p['featured_image'], '/') : null,
                'style_key' => $p['style_key'],
                'body_class' => $p['body_class'],
                'published_at' => \Illuminate\Support\Carbon::parse($p['published_at']),
            ]);
            $post->categories()->sync(collect($p['categories'])->map(fn ($slug) => $categories[$slug]->id ?? null)->filter()->all());
        }
    }

    protected function homeData(): void
    {
        $treatments = [
            ['assets/media/2022/08/icon-e2f16c98.png', 'assets/media/2022/08/icon-d7b42d1d.png', 'جراحة الفتق و ترميم جدار البطن', 'Hernia Surgery and Abdominal Wall Reconstruction',
                'جدار البطن عرضة للعطب و تكون الفتوق لأسباب كثيرة منها ما هو خلقي و منها ماهو مكتسب. و خلاف ما تسببه الفتوق من آلام و تشوه و خلل في الوظائف فإنها أيضاً قد تكون سبباً لبعض المضاعفات الخطيرة و ليس لها علاج إلا التدخل الجراحي و الذي أصبح الأن بسبب تقدم التقنية و تراكم الخبرات هو إجراء مأمون و سهل بإذن الله',
                'The abdominal wall is prone to weakness and hernias for many reasons, some congenital and some acquired. Besides pain, deformity and loss of function, hernias can lead to serious complications, and their only cure is surgery, which, thanks to advances in technology and accumulated experience, is now a safe and easy procedure.'],
            ['assets/media/2022/08/icon-4149a843.png', 'assets/media/2022/08/icon-fd8c3598.png', 'جراحة المناظير', 'Laparoscopic Surgery',
                'إن إبتكار الجراحات المنظارية و ما تبعه من تقدم و تطور في التقنية و الأساليب مهد لعصر جديد في الطب و الجراحة، و أصبحت العمليات الكبيرة و التي كانت تسبب عبئاً جسدياً و نفسياً للمرضى تُجرى بسهولة و يسر و بقليل من الألم و عودة سريعة للحياة الطبيعية و العمل بإذن الله',
                'The invention of laparoscopic surgery and the advances in technique that followed opened a new era in medicine. Major operations that once placed a heavy physical and emotional burden on patients are now performed easily, with little pain and a quick return to normal life and work.'],
            ['assets/media/2022/08/icon-c38d4657.png', 'assets/media/2022/08/icon-ca284af3.png', 'السمنة', 'Obesity',
                'سمنة مرض و سبب للعديد من الأمراض و المشاكل الصحية ، و بالرغم من تحسن الوعي الصحي و زيادة الاهتمام إلا أن معدلات السمنة في إزدياد مضطرد. هناك الكثير من الحلول و الطرق لعلاج السمنة إلا إن الجراحة تمثل الحل الأكثر فعالية و الأطول أثراً لشريحة كبيرة من الذين يعانون من السمنة المفرطة',
                'Obesity is a disease and the cause of many other health problems. Despite better health awareness, obesity rates keep rising. There are many ways to treat obesity, but surgery remains the most effective and longest-lasting solution for many people with severe obesity.'],
        ];
        foreach ($treatments as $i => [$icon, $hover, $ar, $en, $textAr, $textEn]) {
            Treatment::updateOrCreate(['sort' => $i + 1], [
                'icon' => $icon, 'icon_hover' => $hover, 'title' => ['ar' => $ar, 'en' => $en], 'description' => ['ar' => $textAr, 'en' => $textEn],
            ]);
        }

        $app = 'https://apps.apple.com/sa/app/fakeeh-care/id1478742827';
        $clinics = [
            ['hospital', 'حجز  مستشفي الدكتور سليمان فقيه', 'Book at Dr. Soliman Fakeeh Hospital', 'https://goo.gl/maps/hU7cK7dazwihURu77', 'يوم الاحد', 'Sunday'],
            ['hospital', 'حجز  مركز الدكتور سليمان فقيه', 'Book at Dr. Soliman Fakeeh Center', 'https://goo.gl/maps/KkYkj2WqjR2p2bmcA', 'يوم الاثنين', 'Monday'],
        ];
        foreach ($clinics as $i => [$type, $ar, $en, $map, $dayAr, $dayEn]) {
            Clinic::updateOrCreate(['sort' => $i + 1], [
                'type' => $type, 'name' => ['ar' => $ar, 'en' => $en], 'map_url' => $map,
                'day' => ['ar' => $dayAr, 'en' => $dayEn], 'hours' => ['ar' => '5 م - 8 م', 'en' => '5 PM - 8 PM'],
                'app_url' => $app, 'app_label' => ['ar' => 'عبر تطبيق', 'en' => 'Via the app'],
                'phone' => '920012777', 'phone_label' => ['ar' => 'عبر الهاتف', 'en' => 'By phone'],
            ]);
        }
        Clinic::updateOrCreate(['sort' => 3], [
            'type' => 'hotline', 'name' => ['ar' => 'لمرضي الحرس الوطني', 'en' => 'For National Guard patients'],
            'note' => ['ar' => "التواصل من الاحد الي الخميس فقط\n  الساعة 11 صباحا - 3 عصرا", 'en' => "Sunday to Thursday only\n11 AM - 3 PM"],
            'phone' => '0500312233', 'phone_label' => ['ar' => 'عبر الهاتف المخصص', 'en' => 'Dedicated line'],
        ]);

        foreach ([['أمراض الفتق', 'Hernia conditions'], ['أمراض السمنة', 'Obesity conditions'], ['مناظير', 'Laparoscopy']] as $i => [$ar, $en]) {
            Service::updateOrCreate(['sort' => $i + 1], ['name' => ['ar' => $ar, 'en' => $en]]);
        }

        // platform, url, icon, header, footer, doctor, treatments, booking, booking order
        $socials = [
            ['facebook', 'https://www.facebook.com/Drtjteam/', 'fab fa-facebook-f', 1, 1, 1, 1, 1, 6],
            ['twitter', 'https://twitter.com/drtjteam', 'fab fa-twitter', 1, 1, 1, 1, 1, 5],
            ['instagram', 'https://www.instagram.com/drtjteam/?hl=en', 'fab fa-instagram', 1, 1, 1, 1, 1, 1],
            ['snapchat', 'https://t.snapchat.com/cKKo1e6s', 'fab fa-snapchat', 1, 1, 1, 1, 1, 4],
            ['email', 'mailto:doctor-tj@hotmail.com', 'fas fa-envelope', 0, 0, 1, 1, 1, 3],
            ['phone', 'tel:0558115585', 'fas fa-phone', 0, 0, 0, 1, 0, 7],
            ['whatsapp', 'https://wa.me/9660558115585?text=', 'fab fa-whatsapp', 0, 0, 0, 0, 1, 2],
        ];
        foreach ($socials as $i => [$platform, $url, $icon, $h, $f, $d, $t, $b, $bs]) {
            SocialLink::updateOrCreate(['platform' => $platform], [
                'url' => $url, 'icon' => $icon, 'in_header' => $h, 'in_footer' => $f, 'in_doctor' => $d,
                'in_treatments' => $t, 'in_booking' => $b, 'sort' => $i + 1, 'booking_sort' => $bs,
            ]);
        }
    }

    protected function menus(array $pages): void
    {
        $items = [
            ['header', 39, 'الرئيسية', 'Home', null, '/'],
            ['header', 497, 'من نحن', 'About Us', 'about-us', null],
            ['header', 42, 'مواضيع طبية', 'Medical Topics', 'medical-topics', null],
            ['header', 285, 'قصة عبدالله', "Abdallah's Story", 'abdallah-story', null],
            ['header', 73, 'الارشادات', 'Guidelines', 'الارشادات', null],
            ['header', 74, 'احجز موعد', 'Book an Appointment', 'contact-us', null],
            ['header', 43, 'اتصل بنا', 'Contact Us', 'contact-us', null],
            ['footer', 211, 'الأخبار', 'News', 'news', null],
            ['footer', 213, 'الارشادات', 'Guidelines', 'الارشادات', null],
            ['footer', 212, 'اتصل بنا', 'Contact Us', 'contact-us', null],
        ];
        foreach ($items as $i => [$location, $wp, $ar, $en, $page, $url]) {
            MenuItem::updateOrCreate(['location' => $location, 'wp_id' => $wp], [
                'label' => ['ar' => $ar, 'en' => $en], 'page_id' => $page ? $pages[$page]->id : null, 'url' => $url, 'sort' => $i + 1,
            ]);
        }
    }
}
