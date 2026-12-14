<x-layouts.app
    :title="$page->renderedTitle() . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), $page->renderedTitle() => null]">

<div class="hlx-page-head">
    <div>
        <h1 class="hlx-page-title">{{ $page->renderedTitle() }}</h1>
        <p class="hlx-page-subtitle"><x-ui.icon name="clock" /> {{ __('Last updated:') }} {{ optional($page->updated_at)->format('Y-m-d') }}</p>
    </div>
</div>

<article class="hlx-card">
    <div class="hlx-card__body hlx-static-page" style="line-height:1.7;">
        {!! $page->renderedBody() !!}
    </div>
</article>

</x-layouts.app>
