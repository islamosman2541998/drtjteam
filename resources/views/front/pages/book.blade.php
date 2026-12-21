{!! $page->content !!}
@if ($page->file)
<div class="_df_book df-lite" id="df_438" data-title="{{ rawurlencode($page->title) }}" wpoptions="true" thumb="{{ media($page->file_thumb, 'assets/media/2022/10/Untitled.png') }}" thumbtype="bg" ><p class="df-raw-loading">{{ __('site.loading') }}</p></div><script class="df-shortcode-script" type="application/javascript">window.option_df_438 = {!! json_encode(['webgl' => 'false', 'outline' => [], 'forceFit' => 'true', 'autoEnableOutline' => 'false', 'autoEnableThumbnail' => 'false', 'overwritePDFOutline' => 'false', 'direction' => '1', 'pageSize' => '0', 'source' => media($page->file), 'wpOptions' => 'true'], JSON_UNESCAPED_SLASHES) !!}; if(window.DFLIP && window.DFLIP.parseBooks){window.DFLIP.parseBooks();}</script>
@endif
