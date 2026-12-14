@props(['id'])
{{-- Connected players of one server, fed by the parent hlxPoll component (server(id).live). --}}
<div class="hlx-live-players">
    <ul class="hlx-live-players__list" aria-label="{{ __('Players online') }}" x-show="(server({{ (int) $id }}).live || []).length">
        <li class="hlx-live-players__head" aria-hidden="true"><span>{{ __('Player') }}</span><span>{{ __('Kills') }} / {{ __('Deaths') }}</span></li>
        {{-- A fixed number of rows (split between teams) instead of a scroll box clipped mid-row --}}
        <template x-for="team in teams({{ (int) $id }})" :key="team.code">
            <li class="hlx-live-players__team">
                <div class="hlx-live-players__teamhead" x-show="team.name">
                    <span class="hlx-team__dot" :style="{ background: team.color || 'var(--text-muted)' }" aria-hidden="true"></span>
                    <span class="hlx-live-players__teamname" x-text="team.name"></span>
                    <span class="hlx-muted hlx-num" x-text="team.count"></span>
                </div>
                <ul class="hlx-live-players__list" :aria-label="team.name || null">
                    <template x-for="p in team.players" :key="p.id">
                        <li class="hlx-live-players__item">
                            <img :src="'/hlstatsimg/flags/' + ((p.flag || 'unknown').toLowerCase()) + '.gif'" :alt="(p.flag || '').toUpperCase()"
                                 width="16" height="11" loading="lazy" onerror="this.style.visibility='hidden'">
                            <a :href="'{{ url('players') }}/' + p.id" class="hlx-live-players__name" x-text="p.name"></a>
                            <span class="hlx-live-players__score hlx-num" :title="@js(__('Kills')) + ' / ' + @js(__('Deaths'))" x-text="p.kills + ' / ' + p.deaths"></span>
                        </li>
                    </template>
                </ul>
            </li>
        </template>
        <li x-show="hiddenPlayers({{ (int) $id }}) > 0">
            <a href="{{ route('servers.show', (int) $id) }}" class="hlx-link hlx-live-players__more"
               x-text="@js(__('+:count more players')).replace(':count', hiddenPlayers({{ (int) $id }}))"></a>
        </li>
    </ul>
    <p class="hlx-muted hlx-live-players__empty" x-show="!(server({{ (int) $id }}).live || []).length">{{ __('No players online.') }}</p>
</div>
