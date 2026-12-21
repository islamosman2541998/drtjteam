<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Post;
use App\Models\Service;
use App\Support\Captcha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/** Booking and comment submissions (JSON for the Ajax forms, redirect otherwise). */
class FormController extends Controller
{
    public function booking(Request $request)
    {
        if ($request->filled('website')) {
            return $this->ok($request, __('site.booking_sent'));
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => [setting('booking_email_required', true) ? 'required' : 'nullable', 'email:filter', 'max:150'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{6,30}$/'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'message' => ['nullable', 'string', 'max:2000'],
            'source_url' => ['nullable', 'string', 'max:255'],
            'utm_source' => ['nullable', 'string', 'max:190'],
            'utm_medium' => ['nullable', 'string', 'max:190'],
            'utm_campaign' => ['nullable', 'string', 'max:190'],
        ], [], [
            'name' => __('site.name'), 'email' => __('site.email'), 'phone' => __('site.phone'),
            'service_id' => __('site.service'), 'message' => __('site.message'),
        ]);

        $referer = (string) ($data['source_url'] ?? $request->headers->get('referer'));
        parse_str((string) parse_url($referer, PHP_URL_QUERY), $query);
        $appointment = Appointment::create($data + [
            'service_name' => Service::find($data['service_id'])?->getTranslation('name', 'ar'),
            'locale' => app()->getLocale(),
            'source_url' => mb_substr($referer, 0, 255),
            'utm_source' => ($data['utm_source'] ?? null) ?: ($query['utm_source'] ?? null),
            'utm_medium' => ($data['utm_medium'] ?? null) ?: ($query['utm_medium'] ?? null),
            'utm_campaign' => ($data['utm_campaign'] ?? null) ?: ($query['utm_campaign'] ?? null),
            'ip' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
        ]);

        if (($to = setting('booking_notify_email')) && setting('booking_notify_enabled')) {
            try {
                Mail::raw(__('site.booking_mail', [
                    'name' => $appointment->name, 'phone' => $appointment->phone, 'email' => $appointment->email,
                    'service' => $appointment->service_name, 'message' => $appointment->message,
                ]), fn ($m) => $m->to($to)->subject(__('site.booking_mail_subject')));
            } catch (\Throwable $e) {
                Log::warning('Booking mail failed: '.$e->getMessage());
            }
        }

        return $this->ok($request, tsetting('booking_success_message', __('site.booking_sent')), ['lead' => true]);
    }

    public function comment(Request $request, Post $post)
    {
        abort_unless($post->is_active && $post->allow_comments && setting('comments_enabled', true), 404);
        if ($request->filled('website_hp')) {
            return $this->ok($request, __('site.comment_sent'));
        }
        $data = $request->validate([
            'author' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:filter', 'max:150'],
            'url' => ['nullable', 'url', 'max:190'],
            'comment' => ['required', 'string', 'min:3', 'max:3000'],
            'captcha' => ['required'],
        ], [], ['author' => __('site.name'), 'email' => __('site.email'), 'comment' => __('site.comment'), 'captcha' => __('site.captcha_label')]);

        if (! Captcha::check($request->input('captcha'), $request->input('captcha_token'))) {
            return $this->fail($request, ['captcha' => [__('site.captcha_wrong')]]);
        }

        $post->comments()->create([
            'name' => $data['author'], 'email' => $data['email'], 'website' => $data['url'] ?? null, 'body' => $data['comment'],
            'is_approved' => (bool) setting('comments_auto_approve', false),
            'ip' => $request->ip(), 'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
        ]);

        return $this->ok($request, setting('comments_auto_approve', false) ? __('site.comment_published') : __('site.comment_sent'));
    }

    protected function ok(Request $request, string $message, array $extra = [])
    {
        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $message] + $extra)
            : back()->with('site_success', $message);
    }

    protected function fail(Request $request, array $errors)
    {
        return $request->expectsJson()
            ? response()->json(['ok' => false, 'message' => collect($errors)->flatten()->first(), 'errors' => $errors], 422)
            : back()->withErrors($errors)->withInput();
    }
}
