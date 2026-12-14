<x-layouts.app
    :title="($player->lastName ?? __('Player')) . ' — ' . __('Sessions')"
    :breadcrumb="['HLStatsX' => route('home'), 'Players' => route('players.index', ['game' => $player->game]), $player->lastName => route('players.show', $player->playerId), 'Sessions' => null]"
    :gameNav="$player->game"
    activeTab="players">

@include('frontend.players.partials.history-head', ['active' => 'sessions', 'subtitle' => __('Session History')])

<section class="hlx-card" aria-labelledby="player-sessions">
    <div class="hlx-card__header">
        <h2 id="player-sessions" class="hlx-card__title"><x-ui.icon name="clock" /> {{ __('Session History') }}</h2>
        @if($sessions->total())
            <span class="hlx-badge">{{ format_number($sessions->total()) }}</span>
        @endif
    </div>
    @if($sessions->isEmpty())
        <div class="hlx-empty">{{ __('No sessions found.') }}</div>
    @else
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col">{{ __('Date') }}</th>
                    <th scope="col" class="is-num">{{ __('Skill Δ') }}</th>
                    <th scope="col" class="is-num">{{ __('Points') }}</th>
                    <th scope="col" class="is-num">{{ __('Time') }}</th>
                    <th scope="col" class="is-num">{{ __('Kills') }}</th>
                    <th scope="col" class="is-num">{{ __('Deaths') }}</th>
                    <th scope="col" class="is-num">{{ __('K:D') }}</th>
                    <th scope="col" class="is-num">{{ __('Headshots') }}</th>
                    <th scope="col" class="is-num">{{ __('HS:K') }}</th>
                    <th scope="col" class="is-num">{{ __('Suicides') }}</th>
                    <th scope="col" class="is-num">{{ __('TKs') }}</th>
                    <th scope="col" class="is-num">{{ __('Kill Streak') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sessions as $s)
                    @php
                        $ct   = (int)$s->connection_time;
                        $hrs  = str_pad((int)floor($ct/3600), 2, '0', STR_PAD_LEFT);
                        $mins = str_pad((int)floor(($ct%3600)/60), 2, '0', STR_PAD_LEFT);
                        $secs = str_pad((int)($ct%60), 2, '0', STR_PAD_LEFT);
                        $timeStr = "{$hrs}:{$mins}:{$secs}";
                        $skillChange = (int)$s->skill_change;
                    @endphp
                    <tr>
                        <td data-primary class="hlx-mono" style="white-space:nowrap;">{{ $s->eventTime }}</td>
                        <td data-label="{{ __('Skill Δ') }}" class="is-num">
                            <strong style="color:{{ $skillChange >= 0 ? 'var(--status-success)' : 'var(--status-error)' }};">{{ $skillChange >= 0 ? '+' : '' }}{{ $skillChange }}</strong>
                        </td>
                        <td data-label="{{ __('Points') }}" class="is-num">{{ format_number($s->skill) }}</td>
                        <td data-label="{{ __('Time') }}" class="is-num hlx-muted hlx-mono">{{ $timeStr }}</td>
                        <td data-label="{{ __('Kills') }}" class="is-num">{{ format_number($s->kills) }}</td>
                        <td data-label="{{ __('Deaths') }}" class="is-num">{{ format_number($s->deaths) }}</td>
                        <td data-label="{{ __('K:D') }}" class="is-num hlx-muted">{{ $s->kpd }}</td>
                        <td data-label="{{ __('Headshots') }}" class="is-num">{{ format_number($s->headshots) }}</td>
                        <td data-label="{{ __('HS:K') }}" class="is-num hlx-muted">{{ $s->hpk }}</td>
                        <td data-label="{{ __('Suicides') }}" class="is-num">{{ format_number($s->suicides) }}</td>
                        <td data-label="{{ __('TKs') }}" class="is-num">{{ format_number($s->teamkills) }}</td>
                        <td data-label="{{ __('Kill Streak') }}" class="is-num">{{ format_number($s->kill_streak) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if($sessions->hasPages())
            <div class="hlx-card__footer"><x-ui.pagination :paginator="$sessions" /></div>
        @endif
    @endif
</section>

</x-layouts.app>
