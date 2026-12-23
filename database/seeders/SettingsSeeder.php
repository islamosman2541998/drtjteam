<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/** Default values for every setting the dashboard controls. Existing values are kept. */
class SettingsSeeder extends Seeder
{
    public static function defaults(): array
    {
        $t = fn ($ar, $en) => ['ar' => $ar, 'en' => $en];

        return [
            // General
            'site_name' => $t('دكتور طارق جابر / Dr Tariq jaber', 'Dr Tariq Jaber'),
            'site_short_name' => $t('د. طارق جابر', 'Dr Tariq Jaber'),
            'site_tagline' => $t('استشاري الجراحة العامة جراحات السمنة و المناظير و خبير جراحات الفتق و ترميم البطن', 'Consultant General Surgeon, Bariatric and Laparoscopic Surgery, Hernia and Abdominal Wall Reconstruction Expert'),
            'logo' => 'assets/media/2022/08/logo.png',
            'footer_logo' => 'assets/media/2022/08/logo.png',
            'favicon' => 'assets/media/2022/08/cropped-logo-32x32.png',
            'favicon_180' => 'assets/media/2022/08/cropped-logo-180x180.png',
            'favicon_192' => 'assets/media/2022/08/cropped-logo-192x192.png',
            'favicon_270' => 'assets/media/2022/08/cropped-logo-270x270.png',
            'theme_color' => '#162e38',
            'copyright' => $t('جميع الحقوق محفوظة لموقع دكتور طارق', 'All rights reserved © Dr Tariq Jaber'),
            'english_enabled' => true,
            'show_language_switcher' => true,
            'default_banner' => 'assets/media/2022/08/Biobanner2.png',
            'title_bar_overlay' => 'rgba(22, 46, 56, 0.589)',
            'posts_per_page' => 10,
            'comments_enabled' => true,
            'comments_auto_approve' => false,
            'share_buttons_enabled' => true,
            'sidebar_text_enabled' => true,
            'sidebar_calendar_enabled' => true,
            'sidebar_text_title' => $t('Find Us', 'Find Us'),
            'sidebar_text' => $t('<p><strong>Address</strong><br />123 Main Street<br />New York, NY 10001</p><p><strong>Hours</strong><br />Monday&ndash;Friday: 9:00AM&ndash;5:00PM<br />Saturday &amp; Sunday: 11:00AM&ndash;3:00PM</p>', ''),

            // Contact
            'contact_phone' => '0558115585',
            'contact_email' => 'doctor-tj@hotmail.com',
            'contact_whatsapp' => '9660558115585',
            'address_street' => $t('مستشفى الدكتور سليمان فقيه', 'Dr. Soliman Fakeeh Hospital'),
            'address_city' => $t('جدة', 'Jeddah'),
            'address_country' => 'SA',
            'map_query' => 'Dr. Soliman Fakeeh Hospital',
            'map_zoom' => 10,
            'footer_map_enabled' => true,

            // Home page
            'home_sections_order' => ['hero', 'doctor', 'treatments', 'story', 'topics', 'news', 'booking'],
            'home_hero_enabled' => true, 'home_doctor_enabled' => true, 'home_treatments_enabled' => true, 'home_story_enabled' => true,
            'home_topics_enabled' => true, 'home_news_enabled' => true, 'home_booking_enabled' => true,
            'home_hero_title' => $t('د.طــارق جابر', 'Dr. Tariq Jaber'),
            'home_hero_subtitle' => $t('مرجعك لجميع الإجراءات الجراحية في السمنة و المناظير و جدار البطن', 'Your reference for all bariatric, laparoscopic and abdominal wall surgical procedures'),
            'doctor_name' => $t('د. طارق جابر', 'Dr. Tariq Jaber'),
            'doctor_bio' => $t(
                '<span class="selectable-text copyable-text">رئيس اقسام الجراحة بمستشفى الملك خالد للحرس الوطني بجدة</span><br>استشاري الجراحة العامة جراحات السمنة و المناظير<br>رئيس قسم جراحات الجهاز الهضمي العلوي و جراحات السمنة و المناظير في مستشفى الملك خالد للحرس الوطني بجدة<br>عضو هيئة التدريس بجامعة الملك سعود للعلوم الصحية<br>رئيس قسم جراحات الفتق في الجمعية السعودية للجراحة<br><a href="https://herniaclub.com/">رئيس نادي جدة لجراحة الفتق</a><br>خبير جراحات الفتق و ترميم البطن',
                'Chairman of Surgery, King Khalid National Guard Hospital, Jeddah<br>Consultant General Surgeon, Bariatric and Laparoscopic Surgery<br>Head of Upper GI, Bariatric and Laparoscopic Surgery, King Khalid National Guard Hospital, Jeddah<br>Faculty member, King Saud bin Abdulaziz University for Health Sciences<br>Head of the Hernia Surgery Section, Saudi Society of Surgery<br><a href="https://herniaclub.com/">President of the Jeddah Hernia Club</a><br>Expert in hernia surgery and abdominal wall reconstruction'
            ),
            'doctor_button_enabled' => true,
            'doctor_button_text' => $t('المزيد', 'More'),
            'doctor_button_url' => 'about-us',
            'home_treatments_title' => $t('العلاجات', 'Treatments'),
            'story_title' => $t('قصة عبدالله', "Abdallah's Story"),
            'story_text' => $t('تعبر القصة عن حياة عبدالله كيف كان و كيف اصبحت مع مشاكل السمنة', "The story of Abdallah's life: how it was, and how it changed, with obesity problems"),
            'story_image' => 'assets/media/2022/10/Untitled-768x668.png',
            'story_url' => 'abdallah-story',
            'home_topics_title' => $t('مواضيع الطبية', 'Medical Topics'),
            'home_news_title' => $t('الأخبار', 'News'),
            'home_news_count' => 2,
            'booking_title' => $t('حجز موعد', 'Book an Appointment'),
            'booking_subtitle' => $t('حياة جديدة مع دكتور طارق جابر', 'A new life with Dr. Tariq Jaber'),
            'booking_team_text' => $t('للتواصل مع الفريق', 'Contact the team'),
            'booking_phone_label' => $t('عبر الهاتف', 'By phone'),
            'booking_form_enabled' => true,
            'booking_email_required' => true,
            'booking_success_message' => $t('تم استلام طلبك بنجاح، سيتواصل معك الفريق قريباً.', 'Your request has been received. Our team will contact you soon.'),
            'booking_notify_enabled' => true,
            'booking_notify_email' => 'info@drtjteam.com',

            // Loading screen
            'preloader_enabled' => true,
            'preloader_logo' => 'assets/media/2022/08/logo.png',
            'preloader_bg' => '#ffffff',
            'preloader_accent' => '#1aa439',
            'preloader_dark' => '#162e38',
            'preloader_text' => $t('', ''),
            'preloader_min_seconds' => 3,
            'preloader_max_seconds' => 6,

            // Login page
            'login_title' => $t('لوحة التحكم', 'Dashboard'),
            'login_subtitle' => $t('سجّل الدخول لإدارة موقع د. طارق جابر', 'Sign in to manage the Dr Tariq Jaber website'),
            'login_logo' => 'assets/media/2022/08/logo.png',
            'login_bg' => 'assets/media/2022/08/doctor-istock-1113861-16539290861.jpg',
            'login_color' => '#1aa439',
            'login_remember' => true,
            'login_max_attempts' => 5,
            'login_lockout_minutes' => 15,

            // SEO
            'seo_indexing' => true,
            'seo_title_format' => $t('%title% - %site%', '%title% - %site%'),
            'seo_share_title' => $t('دكتور طارق جابر / Dr Tariq jaber', 'Dr Tariq Jaber'),
            'seo_home_title' => $t('د. طارق جابر | استشاري جراحة السمنة والمناظير والفتق في جدة', 'Dr Tariq Jaber | Bariatric, Laparoscopic & Hernia Surgeon in Jeddah'),
            'seo_description' => $t('د. طارق جابر استشاري الجراحة العامة جراحات السمنة و المناظير خبير جراحات الفتق و ترميم و رئيس نادي جدة لجراحة الفتق', 'Dr Tariq Jaber, consultant general surgeon in bariatric and laparoscopic surgery, hernia and abdominal wall reconstruction expert and president of the Jeddah Hernia Club.'),
            'seo_home_description' => $t('', ''),
            'seo_keywords' => $t('د. طارق جابر, جراحة السمنة, جراحة المناظير, جراحة الفتق, ترميم جدار البطن, تكميم المعدة, جدة', 'Dr Tariq Jaber, bariatric surgery, laparoscopic surgery, hernia surgery, abdominal wall reconstruction, sleeve gastrectomy, Jeddah'),
            'seo_og_image' => 'assets/media/share/dr-tariq-jaber.jpg',
            'seo_twitter_handle' => '@drtjteam',
            'seo_facebook_app_id' => '',
            'schema_type' => 'Physician',
            'verify_google' => 'Gqfz6dpKJfQbpoUaUdH4oYjfdT0TJq-AzqwnDjWVj9w', 'verify_bing' => '', 'verify_yandex' => '081afd5d00141d6c', 'verify_pinterest' => '', 'verify_facebook' => '',
            'sitemap_pages' => true, 'sitemap_posts' => true, 'sitemap_news' => true, 'sitemap_categories' => true,
            'sitemap_include_english' => true,
            'robots_extra' => '',

            // Ads and tracking (all off until an ID is entered)
            'tracking_enabled' => true,
            'ga4_enabled' => true, 'ga4_id' => 'G-BZ12W73D5K',
            'gtm_enabled' => false, 'gtm_id' => '',
            'gads_enabled' => false, 'gads_id' => '', 'gads_label' => '',
            'meta_pixel_enabled' => false, 'meta_pixel_id' => '',
            'snap_pixel_enabled' => false, 'snap_pixel_id' => '',
            'tiktok_pixel_enabled' => false, 'tiktok_pixel_id' => '',
            'x_pixel_enabled' => false, 'x_pixel_id' => '', 'x_lead_event_id' => '',
            'linkedin_enabled' => false, 'linkedin_id' => '', 'linkedin_conversion_id' => '',
            'clarity_enabled' => false, 'clarity_id' => '',
            'custom_head_enabled' => false, 'custom_head_code' => '',
            'custom_body_enabled' => false, 'custom_body_code' => '',

            // Performance
            'page_cache_enabled' => true,
            'page_cache_minutes' => 60,
        ];
    }

    public function run(): void
    {
        foreach (self::defaults() as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
