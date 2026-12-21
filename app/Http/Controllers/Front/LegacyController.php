<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

/**
 * Old WordPress addresses that Google, image search and shared links still point to.
 * Each one is sent permanently (301) to where the same thing lives now.
 */
class LegacyController extends Controller
{
    /** Files that were renamed when the site moved. */
    private const RENAMED = [
        '2023/01/قصة-عبدالله-.pdf' => 'abdallah-story.pdf',
        '2022/08/imgbin-surgery-hospital-health-care-medicine-physician-others-sQnr2XBRKSfLcP5i2UWe0xdjc-removebg-preview.png' => '2022/08/icon-e2f16c98.png',
        '2022/08/imgbin-surgery-hospital-health-care-medicine-physician-others-sQnr-1.png' => '2022/08/icon-4149a843.png',
        '2022/08/imgbin-surgery-hospital-health-care-medicine-physician-others-sQnr-2.png' => '2022/08/icon-c38d4657.png',
        '2022/08/cropped-logo.png' => '2022/08/cropped-logo-270x270.png',
    ];

    /** /wp-content/uploads/2023/02/photo.jpeg → /assets/media/2023/02/photo.jpeg */
    public function upload(string $path): RedirectResponse
    {
        $path = rawurldecode($path);
        if (str_contains($path, '..')) {
            abort(404);
        }

        $target = self::RENAMED[$path] ?? $path;
        if (! is_file(public_path('assets/media/'.$target))) {
            // A resized copy (photo-300x200.jpeg) that no longer exists falls back to the original.
            $original = preg_replace('/-\d+x\d+(?=\.[a-z0-9]+$)/i', '', $target);
            abort_unless($original !== $target && is_file(public_path('assets/media/'.$original)), 404);
            $target = $original;
        }

        return redirect()->to($this->assetUrl('assets/media/'.$target), 301);
    }

    /** All in One SEO sitemap names → the new sitemaps. */
    public function sitemap(string $type): RedirectResponse
    {
        $map = ['post' => 'posts', 'page' => 'pages', 'category' => 'categories', 'news' => 'news'];
        abort_unless(isset($map[$type]), 404);

        return redirect()->to(url("sitemap-{$map[$type]}.xml"), 301);
    }

    /** /comments/feed and /any-post/feed → the site feed. */
    public function feed(): RedirectResponse
    {
        return redirect()->to(url('feed'), 301);
    }

    private function assetUrl(string $path): string
    {
        return url(implode('/', array_map('rawurlencode', explode('/', $path))));
    }
}
