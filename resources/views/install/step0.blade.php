<x-install.layout>
    <h1>Installation — Prérequis</h1>
    <p class="subtitle">Vérification de la configuration du serveur</p>

    <ul style="list-style:none; font-size:14px; line-height:2;">
        @foreach($checks as $check)
            <li style="color: {{ $check['ok'] ? '#3fb950' : ($check['required'] ? '#f85149' : '#c9a84c') }};">
                {{ $check['ok'] ? '✔' : ($check['required'] ? '✘' : '⚠') }}
                <span style="color:#e6edf3;">{{ $check['label'] }}</span>
                @unless($check['ok'] || $check['required']) <small>(optionnel)</small> @endunless
            </li>
        @endforeach
    </ul>

    @if($ok)
        <div class="success">Le serveur remplit les conditions requises.</div>
        <div class="btn-row">
            <a href="{{ route('install.step1') }}" class="btn btn-primary">Continuer →</a>
        </div>
    @else
        <div class="error">Corrigez les points marqués ✘ puis rechargez la page.</div>
        <div class="btn-row">
            <a href="{{ route('install.step0') }}" class="btn btn-secondary">Revérifier</a>
        </div>
    @endif
</x-install.layout>
