@extends('front.layout')
@section('main')
@php($author = $post->author)
<main id="main" class="aux-main aux-territory  aux-single aux-boxed-container aux-content-top-margin no-sidebar aux-sidebar-style-border aux-user-entry" >
  <div class="aux-wrapper">
    <div class="aux-container aux-fold">
      <div id="primary" class="aux-primary" >
        <div class="content" role="main"  >
          <article class="aux-simple-context {{ $post->cssClasses() }}" >
            <div class="entry-main">
              <header class="entry-header ">
                <h1 class="entry-title ">{{ $post->title }}</h1>
                <div class="entry-format">
                  <div class="post-format"> </div>
                </div>
              </header>
              <div class="entry-info ">
                <div class="entry-date"><time datetime="{{ optional($post->published_at)->toIso8601String() }}" >{{ ar_date($post->published_at) }}</time></div>
                @if ($author)
                <div class="entry-author">
                  <span class="meta-sep">{{ __('site.by') }}</span>
                  <span class="author vcard">
                    <a href="{{ $author->url() }}" rel="author" title="{{ __('site.all_posts_by', ['name' => $author->name]) }}" >
                      {{ $author->name }}                                                            </a>
                  </span>
                </div>
                @endif
                <div class="entry-comments">
                  <span class="meta-sep">{{ __('site.with') }}</span>
                  <span class="meta-comment">{{ $comments->isEmpty() ? __('site.no_comments') : trans_choice('site.comments_count', $comments->count(), ['count' => $comments->count()]) }}</span>
                </div>
              </div>
              <div class="entry-content">
                {!! $post->content !!}
                <div class="clear"></div>                                                </div>
              <footer class="entry-meta">
                <div class="entry-tax"><span>{{ __('site.tags') }} : {{ __('site.no_tags') }}</span></div>
                <div class="aux-single-post-share{{ setting('share_buttons_enabled', true) ? ' dt-share-wrap' : '' }}">
                  <div class="aux-tooltip-socials aux-tooltip-dark aux-socials aux-icon-left aux-medium aux-tooltip-social-no-text" @if (setting('share_buttons_enabled', true)) role="button" tabindex="0" aria-label="{{ __('site.share') }}" @endif>
                    <span class="aux-icon auxicon-share" ></span>
                  </div>
                  @if (setting('share_buttons_enabled', true))
                    @include('front.partials.share', ['url' => $post->url(), 'title' => $post->title])
                  @endif
                </div>
              </footer>
            </div>
            <nav class="aux-next-prev-posts nav-skin-minimal">
              @if ($prev)
              <section class="np-prev-section "   >
                <a href="{{ $prev->url() }}">
                  <div class="np-arrow">
                    <div class="aux-arrow-nav aux-hover-slide aux-round aux-outline aux-medium">
                      <span class="aux-overlay"></span>
                      <span class="aux-svg-arrow aux-medium-left"></span>
                      <span class="aux-hover-arrow aux-svg-arrow aux-medium-left aux-white"></span>
                    </div>
                  </div>
                  <p class="np-nav-text">{{ __('site.previous_post') }}</p>
                  <h4 class="np-title">{{ $prev->title }}</h4>
                </a>
              </section>
              @endif
              @if ($next)
              <section class="np-next-section "   >
                <a href="{{ $next->url() }}">
                  <div class="np-arrow">
                    <div class="aux-arrow-nav aux-hover-slide aux-round aux-outline aux-medium">
                      <span class="aux-overlay"></span>
                      <span class="aux-svg-arrow aux-medium-right"></span>
                      <span class="aux-hover-arrow aux-svg-arrow aux-medium-right aux-white"></span>
                    </div>
                  </div>
                  <p class="np-nav-text">{{ __('site.next_post') }}</p>
                  <h4 class="np-title">{{ $next->title }}</h4>
                </a>
              </section>
              @endif
            </nav>
          </article>
          @if ($comments->isNotEmpty())
          <div id="comments" class="comments-area">
            <h3 class="comments-title">{{ trans_choice('site.comments_count', $comments->count(), ['count' => $comments->count()]) }}</h3>
            <ol class="commentlist aux-commentlist skin-arrow-links">
              @foreach ($comments as $comment)
              <li class="comment even thread-even depth-1" id="comment-{{ $comment->id }}">
                <div class="comment-body">
                  <div class="comment-author vcard"><b class="fn">{{ $comment->name }}</b></div>
                  <div class="comment-meta commentmetadata"><time datetime="{{ $comment->created_at->toIso8601String() }}">{{ ar_date($comment->created_at) }}</time></div>
                  <div class="comment-content">{!! nl2br(e($comment->body)) !!}</div>
                </div>
              </li>
              @endforeach
            </ol>
          </div>
          @endif
          @if ($post->allow_comments && setting('comments_enabled', true))
          <div id="respond" class="comment-respond">
            <h3 id="reply-title" class="comment-reply-title"><span>{{ __('site.add_comment') }}</span> <small><a rel="nofollow" id="cancel-comment-reply-link" href="#respond" style="display:none;">{{ __('site.cancel_reply') }}</a></small></h3><form action="{{ lurl('comments/'.$post->id, null, false) }}" method="post" id="commentform" class="comment-form " data-comment><p class = "comment-notes">{{ __('site.comment_notes') }}</p><div class="aux-input-group aux-inline-inputs"><input type="text"  name="author" id="author" placeholder="{{ __('site.name_required') }}" value="" size="22" aria-required='true' required maxlength="100" /></div>
              <div class="aux-input-group aux-inline-inputs"><input type="email" name="email"  id="email"  placeholder="{{ __('site.email_required') }}" value="" aria-required='true' required maxlength="150" /></div>
              <div class="aux-input-group aux-inline-inputs"><input type="url"   name="url"    id="url"    placeholder="{{ __('site.website') }}" value="" size="22" maxlength="190" /></div>
              <div style="display:none"><input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off"></div>
              <div class="aux-form-cookies-consent comment-form-cookies-consent"><input id="wp-comment-cookies-consent" name="remember" class="aux-checkbox" type="checkbox" value="yes" /><label for="wp-comment-cookies-consent">{{ __('site.remember_me_comment') }}</label></div>
              @php([$q, $token] = \App\Support\Captcha::make())
              <p class="aiowps-captcha hide-when-displaying-tfa-input"><label for="aiowps-captcha-answer">{{ __('site.captcha_label') }} </label><div class="aiowps-captcha-equation hide-when-displaying-tfa-input"><strong>{!! $q !!}<input type="text" size="2" id="aiowps-captcha-answer" name="captcha" value="" autocomplete="off" required inputmode="numeric" /><input type="hidden" name="captcha_token" value="{{ $token }}"></strong></div></p><div class="aux-input-group aux-block-inputs"><textarea name="comment" id="comment" cols="58" rows="10" placeholder="{{ __('site.comment') }}" required maxlength="3000"></textarea></div><p class="form-submit"><input name="submit" type="submit" id="submit" class="submit" value="{{ __('site.submit') }}" />
              </p></form>	</div>
          @endif
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
