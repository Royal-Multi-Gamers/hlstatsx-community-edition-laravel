<x-layouts.app
    :title="$award->name . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Awards' => route('awards.index', ['game' => $game]), $award->name => null]"
    :gameNav="$game"
    activeTab="awards">

<div class="hlx-page-head">
    <div class="hlx-row" style="flex-wrap:nowrap; min-width:0;">
        <img src="{{ asset('hlstatsimg/games/'.$realgame.'/dawards/'.rawurlencode(strtolower($award->awardType.'_'.$award->code).'.png')) }}"
             alt="" width="64" height="64" style="object-fit:contain; flex-shrink:0;"
             onerror="this.onerror=()=>this.remove();this.src='{{ asset('hlstatsimg/games/'.$realgame.'/dawards/w_standard.png') }}'">
        <div style="min-width:0;">
            <h1 class="hlx-page-title">{{ $award->name }}</h1>
            <p class="hlx-page-subtitle">{{ $award->verb }}</p>
        </div>
    </div>
    <a href="{{ route('awards.index', ['game' => $game]) }}" class="hlx-btn hlx-btn--ghost hlx-btn--sm"><x-ui.icon name="back" /> {{ __('Awards') }}</a>
</div>

<section class="hlx-card" aria-labelledby="award-history">
    <div class="hlx-card__header">
        <h2 id="award-history" class="hlx-card__title"><x-ui.icon name="trophy" /> {{ __('Award History') }}</h2>
    </div>
    @if($history->isEmpty())
        <div class="hlx-empty">{{ __('No award history found.') }}</div>
    @else
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col">{{ __('Date') }}</th>
                    <th scope="col">{{ __('Player') }}</th>
                    <th scope="col" class="is-num">{{ __('Count') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($history as $row)
                    <tr>
                        <td data-label="{{ __('Date') }}" class="hlx-muted">{{ \Carbon\Carbon::parse($row->awardTime)->locale(app()->getLocale())->translatedFormat('d F Y') }}</td>
                        <td data-primary>
                            <span class="hlx-row" style="flex-wrap:nowrap;">
                                <x-ui.flag :code="$row->flag ?? ''" />
                                <a href="{{ route('players.show', $row->playerId) }}" class="hlx-link hlx-truncate">{{ $row->lastName }}</a>
                            </span>
                        </td>
                        <td data-label="{{ __('Count') }}" class="is-num">{{ format_number($row->count) }} {{ $award->verb }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if($history->hasPages())
            <div class="hlx-card__footer"><x-ui.pagination :paginator="$history" /></div>
        @endif
    @endif
</section>

</x-layouts.app>
