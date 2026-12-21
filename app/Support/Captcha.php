<?php

namespace App\Support;

use Illuminate\Support\Facades\Crypt;

/** Small math question like the original site, stateless so cached pages keep working. */
class Captcha
{
    protected const WORDS_AR = ['صفر', 'واحد', 'اثنان', 'ثلاثة', 'أربعة', 'خمسة', 'ستة', 'سبعة', 'ثمانية', 'تسعة', 'عشرة', 'أحد عشر', 'اثنا عشر', 'ثلاثة عشر', 'أربعة عشر', 'خمسة عشر', 'ستة عشر', 'سبعة عشر', 'ثمانية عشر', 'تسعة عشر', 'عشرون'];

    protected const WORDS_EN = ['zero', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen', 'twenty'];

    /** @return array{0: string, 1: string} [question html, token] */
    public static function make(): array
    {
        $op = random_int(0, 2);
        $a = random_int(1, 20);
        $b = $op === 1 ? random_int(1, $a) : random_int(1, $op === 2 ? 5 : 20);
        $answer = [$a + $b, $a - $b, $a * $b][$op];
        $words = is_rtl() ? self::WORDS_AR : self::WORDS_EN;
        $show = fn ($n) => random_int(0, 1) ? $words[$n] : (string) $n;
        $question = e($show($a)).' '.['&#43;', '&#8722;', '&#215;'][$op].' '.e($show($b)).' = ';

        return [$question, Crypt::encryptString($answer.'|'.time())];
    }

    public static function check(?string $answer, ?string $token): bool
    {
        try {
            [$expected, $time] = explode('|', Crypt::decryptString((string) $token));
        } catch (\Throwable) {
            return false;
        }

        return time() - (int) $time < 7 * 86400 && trim((string) $answer) === $expected;
    }
}
