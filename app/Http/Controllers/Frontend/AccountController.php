<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Player;
use App\Models\PlayerUniqueId;
use App\Models\User;
use App\Notifications\ConfirmAccountDeletion;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccountController extends Controller
{
    private const STEAM64_BASE = 76561197960265728;

    public function index(Request $request): View
    {
        $user = $request->user();
        $player = null;

        if ($user && !$user->player_id && !empty($user->steam_id)) {
            $linkedPlayerId = $this->resolvePlayerIdFromSteamId((string) $user->steam_id);
            if ($linkedPlayerId !== null) {
                $user->player_id = $linkedPlayerId;
                $user->save();
            }
        }

        if ($user && $user->player_id) {
            $player = Player::query()->find($user->player_id);
        }

        return view('frontend.account.index', [
            'user' => $user,
            'player' => $player,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (!$user || empty($user->steam_id)) {
            return redirect()->route('account.index')->withErrors([
                'steam' => __('No player profile linked to this account.'),
            ]);
        }

        $data = $request->validate([
            'fullName' => ['nullable', 'string', 'max:128', 'regex:/^[^<>]*$/'],
            'email' => ['nullable', 'email:rfc,dns', 'max:64'],
            'homepage' => ['nullable', 'url', 'max:64'],
        ]);

        $playerIds = $this->resolvePlayerIdsFromSteamId((string) $user->steam_id);

        if (empty($playerIds) && $user->player_id) {
            $playerIds = [(int) $user->player_id];
        }

        if (empty($playerIds)) {
            return redirect()->route('account.index')->withErrors([
                'steam' => __('No player profile linked to this account.'),
            ]);
        }

        Player::query()
            ->whereIn('playerId', $playerIds)
            ->update([
                'fullName' => $data['fullName'] ?: null,
                'email' => $data['email'] ?: null,
                'homepage' => $data['homepage'] ?: null,
            ]);

        return redirect()->route('account.index')->with('success', __('Profile updated successfully.'));
    }

    public function updateEmail(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'account_email' => [
                'required', 'email:rfc', 'max:255',
                'not_regex:/' . preg_quote(User::PLACEHOLDER_EMAIL_DOMAIN, '/') . '$/i',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        if ($data['account_email'] !== $user->email || !$user->hasVerifiedEmail()) {
            $user->forceFill(['email' => $data['account_email'], 'email_verified_at' => null])->save();
            $user->sendEmailVerificationNotification();
        }

        return redirect()->route('account.index')
            ->with('success', __('A confirmation link has been sent to :email.', ['email' => $user->email]));
    }

    public function verifyEmail(EmailVerificationRequest $request): RedirectResponse
    {
        $request->fulfill();

        return redirect()->route('account.index')->with('success', __('Your e-mail address is confirmed.'));
    }

    public function requestDeletion(Request $request): RedirectResponse
    {
        $user = $request->user();

        $url = URL::temporarySignedRoute('account.delete.confirm', now()->addMinutes(60), ['user' => $user->id]);
        $user->notify(new ConfirmAccountDeletion($url));

        return redirect()->route('account.index')
            ->with('success', __('A confirmation link has been sent to :email.', ['email' => $user->email]));
    }

    public function confirmDeletion(Request $request, User $user): View
    {
        // GET only shows a button: mail scanners that prefetch links must not delete anything.
        return view('frontend.account.delete', [
            'user' => $user,
            'action' => $request->fullUrl(),
        ]);
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $playerIds = $this->resolvePlayerIdsFromSteamId((string) $user->steam_id);
        if ($user->player_id) {
            $playerIds[] = (int) $user->player_id;
        }

        DB::transaction(function () use ($user, $playerIds) {
            $this->purgePlayers(array_values(array_unique($playerIds)));
            $user->delete();
        });

        if ((int) Auth::id() === (int) $user->id) {
            Auth::guard('admin')->logout();
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('home')->with('success', __('Your account and statistics have been deleted.'));
    }

    /**
     * Every table of the HLstatsX schema that stores a player reference.
     * Tables missing from a given install are skipped.
     */
    private const PLAYER_TABLES = [
        'hlstats_Events_ChangeName' => ['playerId'],
        'hlstats_Events_ChangeRole' => ['playerId'],
        'hlstats_Events_ChangeTeam' => ['playerId'],
        'hlstats_Events_Chat' => ['playerId'],
        'hlstats_Events_Connects' => ['playerId'],
        'hlstats_Events_Disconnects' => ['playerId'],
        'hlstats_Events_Entries' => ['playerId'],
        'hlstats_Events_Frags' => ['killerId', 'victimId'],
        'hlstats_Events_Latency' => ['playerId'],
        'hlstats_Events_PlayerActions' => ['playerId'],
        'hlstats_Events_PlayerPlayerActions' => ['playerId', 'victimId'],
        'hlstats_Events_Statsme' => ['playerId'],
        'hlstats_Events_Statsme2' => ['playerId'],
        'hlstats_Events_StatsmeLatency' => ['playerId'],
        'hlstats_Events_StatsmeTime' => ['playerId'],
        'hlstats_Events_Suicides' => ['playerId'],
        'hlstats_Events_TeamBonuses' => ['playerId'],
        'hlstats_Events_Teamkills' => ['killerId', 'victimId'],
        'hlstats_Livestats' => ['player_id'],
        'hlstats_PlayerNames' => ['playerId'],
        'hlstats_PlayerUniqueIds' => ['playerId'],
        'hlstats_Players_Awards' => ['playerId'],
        'hlstats_Players_History' => ['playerId'],
        'hlstats_Players_Ribbons' => ['playerId'],
        'hlstats_Players' => ['playerId'],
    ];

    /** @param int[] $playerIds */
    private function purgePlayers(array $playerIds): void
    {
        if (empty($playerIds)) {
            return;
        }

        foreach (self::PLAYER_TABLES as $table => $columns) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            DB::table($table)->where(function ($q) use ($columns, $playerIds) {
                foreach ($columns as $column) {
                    $q->orWhereIn($column, $playerIds);
                }
            })->delete();
        }

        if (Schema::hasTable('hlstats_Awards')) {
            DB::table('hlstats_Awards')->whereIn('d_winner_id', $playerIds)->update(['d_winner_id' => null, 'd_winner_count' => null]);
            DB::table('hlstats_Awards')->whereIn('g_winner_id', $playerIds)->update(['g_winner_id' => null, 'g_winner_count' => null]);
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', __('You have been signed out.'));
    }

    private function resolvePlayerIdFromSteamId(string $steamId64): ?int
    {
        $playerIds = $this->resolvePlayerIdsFromSteamId($steamId64);
        if (empty($playerIds)) {
            return null;
        }

        return (int) Player::query()
            ->whereIn('playerId', $playerIds)
            ->orderByDesc('activity')
            ->orderByDesc('kills')
            ->value('playerId');
    }

    private function resolvePlayerIdsFromSteamId(string $steamId64): array
    {
        if (!ctype_digit($steamId64)) {
            return [];
        }

        $accountId = (int) $steamId64 - self::STEAM64_BASE;
        if ($accountId < 0) {
            return [];
        }

        $y = $accountId % 2;
        $z = intdiv($accountId - $y, 2);

        $candidateIds = array_values(array_unique(array_filter([
            $steamId64,
            'STEAM_0:' . $y . ':' . $z,
            'STEAM_1:' . $y . ':' . $z,
            '[U:1:' . $accountId . ']',
            $y . ':' . $z,
            '0:' . $accountId,
            '1:' . $accountId,
            (string) $accountId,
        ])));

        if (empty($candidateIds)) {
            return [];
        }

        $playerIds = PlayerUniqueId::query()
            ->whereIn('uniqueId', $candidateIds)
            ->pluck('playerId')
            ->unique()
            ->values()
            ->all();

        return array_map('intval', $playerIds);
    }
}
