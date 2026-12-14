@props(['teams'])
{{-- Connected players, one block per team (side by side when there are several). Expects StatsService::getServerTeams(). --}}
@php $count = $teams->sum(fn ($t) => $t->players->count()); @endphp
@if($count === 0)
    <div class="hlx-empty">{{ __('Server is empty or offline.') }}</div>
@else
    <div @class(['hlx-teams', 'hlx-teams--split' => $teams->count() > 1])>
        @foreach($teams as $team)
            <section class="hlx-team" aria-label="{{ $team->name }}">
                @if($teams->count() > 1)
                    <header class="hlx-team__head">
                        <span class="hlx-team__dot" style="background:{{ $team->color ?? 'var(--text-muted)' }};" aria-hidden="true"></span>
                        <strong class="hlx-team__name">{{ $team->name }}</strong>
                        <span class="hlx-muted">{{ trans_choice(':count player|:count players', $team->players->count()) }}</span>
                        <span class="hlx-team__score hlx-num">
                            @if($team->wins !== null)
                                <span title="{{ __('Rounds won on this map') }}">{{ __(':count rounds', ['count' => format_number($team->wins)]) }}</span> ·
                            @endif
                            {{ format_number($team->kills) }} {{ __('kills') }}
                        </span>
                    </header>
                @endif
                <table class="hlx-table hlx-table--stack">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">{{ __('Player') }}</th>
                            <th scope="col" class="is-num">{{ __('Kills') }}</th>
                            <th scope="col" class="is-num">{{ __('Deaths') }}</th>
                            <th scope="col" class="is-num">{{ __('Headshots') }}</th>
                            <th scope="col" class="is-num">{{ __('Points') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($team->players as $i => $lp)
                            <tr>
                                <td data-label="#"><span class="hlx-rank">{{ $i + 1 }}</span></td>
                                <td data-primary><x-ui.player-link :player="(object) $lp" /></td>
                                <td data-label="{{ __('Kills') }}" class="is-num">{{ format_number($lp->live_kills ?? 0) }}</td>
                                <td data-label="{{ __('Deaths') }}" class="is-num">{{ format_number($lp->live_deaths ?? 0) }}</td>
                                <td data-label="{{ __('Headshots') }}" class="is-num">{{ format_number($lp->live_hs ?? 0) }}</td>
                                <td data-label="{{ __('Points') }}" class="is-num"><strong>{{ format_number($lp->skill ?? 0) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
        @endforeach
    </div>
@endif
