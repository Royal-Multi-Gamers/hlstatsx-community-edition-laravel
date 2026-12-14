<x-layouts.app
    :title="__('Bans') . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Bans' => null]"
    :gameNav="$game"
    activeTab="bans">

    <div class="hlx-page-head">
        <div>
            <h1 class="hlx-page-title">{{ __('Bans') }}</h1>
            <p class="hlx-page-subtitle">{{ format_number($bans->total(), 0, ',', ' ') }} {{ __('Bans') }}</p>
        </div>
    </div>

    <section class="hlx-card" aria-labelledby="bans-list">
        <div class="hlx-card__header">
            <h2 id="bans-list" class="hlx-card__title"><x-ui.icon name="ban" /> {{ __('Bans') }}</h2>
        </div>
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col" aria-sort="descending">{{ __('Date') }}</th>
                    <th scope="col">{{ __('Player') }}</th>
                    <th scope="col">{{ __('Reason') }}</th>
                    <th scope="col">{{ __('Expires') }}</th>
                    <th scope="col">{{ __('Status') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bans as $ban)
                    <tr>
                        <td data-label="{{ __('Date') }}" class="hlx-mono hlx-muted">{{ \Carbon\Carbon::parse($ban->created)->format('Y-m-d H:i') }}</td>
                        <td data-primary>
                            @if($ban->player)
                                <x-ui.player-link :player="$ban->player" />
                            @else
                                <span class="hlx-muted">—</span>
                            @endif
                        </td>
                        <td data-label="{{ __('Reason') }}" class="is-wrap" style="max-width:400px; word-break:break-word;">{{ $ban->reason ?: '—' }}</td>
                        <td data-label="{{ __('Expires') }}">
                            @if($ban->isPermanent())
                                <span class="hlx-badge hlx-badge--error">{{ __('Permanent') }}</span>
                            @else
                                <span class="hlx-mono">{{ \Carbon\Carbon::parse($ban->expires)->format('Y-m-d') }}</span>
                            @endif
                        </td>
                        <td data-label="{{ __('Status') }}">
                            @if($ban->isActive())
                                <span class="hlx-badge hlx-badge--error">{{ __('Active') }}</span>
                            @else
                                <span class="hlx-badge hlx-badge--success">{{ __('Expired') }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="hlx-empty">{{ __('No bans found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($bans->hasPages())
            <div class="hlx-card__footer">
                <x-ui.pagination :paginator="$bans" />
            </div>
        @endif
    </section>

</x-layouts.app>
