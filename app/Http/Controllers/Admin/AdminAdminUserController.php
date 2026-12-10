<?php
/*
 * HLStatsX Community Edition - Laravel Rebase
 * A modern Laravel 13 rewrite of the HLStatsX:CE web frontend, preserving the original MySQL schema.
 *
 * A long lineage of open-source stats for Half-Life & Source engine games:
 *   HLstats (Simon Garner, 2001) -> HLstatsX (Tobias Oetzel, 2005)
 *   -> HLstatsX:CE (Nicholas Hastings, 2008) -> This rebase (Royal-Multi-Gamers, 2026)
 *
 * Perl daemon sourced from SnipeZilla/HLSTATS-2.
 *
 * Copyright (C) 2025-2026 Royal-Multi-Gamers
 * Licensed under the GNU General Public License v2.0
 * https://www.gnu.org/licenses/gpl-2.0.html
 *
 * https://github.com/Royal-Multi-Gamers/hlstatsx-community-edition-laravel
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminAdminUserController extends Controller
{
    private const STEAM_ID64_REGEX = '/^7656119\d{10}$/';

    public function index()
    {
        $users = DB::table('hlstats_Users')->orderBy('username')->get();
        return view('admin.admin-users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.admin-users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:16', 'unique:hlstats_Users,username', 'unique:hlstats_Admins,username'],
            'steam_id' => ['nullable', 'regex:' . self::STEAM_ID64_REGEX, 'unique:hlstats_Admins,steam_id'],
            // A Steam-only admin never uses a password; one is still stored so the column is never empty.
            'password' => ['nullable', 'required_without:steam_id', 'string', 'min:12'],
            'acclevel' => ['required', 'integer', 'in:0,80,100'],
        ]);

        $hash = Hash::make($data['password'] ?? Str::password(32));

        DB::table('hlstats_Users')->insert([
            'username' => $data['username'],
            'password' => $hash,
            'acclevel' => $data['acclevel'],
            'playerId' => 0,
        ]);

        $this->syncAdmin($data['username'], (int) $data['acclevel'], $data['steam_id'] ?? null, $hash);

        return redirect()->route('admin.admin-users.index')->with('success', 'User created.');
    }

    public function edit(string $username)
    {
        $user = DB::table('hlstats_Users')->where('username', $username)->firstOrFail();
        $steamId = DB::table('hlstats_Admins')->where('username', $username)->value('steam_id');
        return view('admin.admin-users.edit', compact('user', 'steamId'));
    }

    public function update(Request $request, string $username)
    {
        $user = DB::table('hlstats_Users')->where('username', $username)->firstOrFail();

        $rules = [
            'acclevel' => ['required', 'integer', 'in:0,80,100'],
            'steam_id' => ['nullable', 'regex:' . self::STEAM_ID64_REGEX,
                Rule::unique('hlstats_Admins', 'steam_id')->ignore($username, 'username')],
        ];
        if ($request->filled('password')) {
            $rules['password'] = ['string', 'min:12'];
        }
        $data = $request->validate($rules);

        $update = ['acclevel' => $data['acclevel']];
        if ($request->filled('password')) {
            $update['password'] = Hash::make($request->password);
        }

        DB::table('hlstats_Users')->where('username', $username)->update($update);

        $this->syncAdmin($username, (int) $data['acclevel'], $data['steam_id'] ?? null, $update['password'] ?? $user->password);

        return redirect()->route('admin.admin-users.index')->with('success', 'User updated.');
    }

    /**
     * hlstats_Admins is what the admin guard reads, so access level and Steam ID
     * set here must land there too; "No Access" removes the admin entry.
     */
    private function syncAdmin(string $username, int $acclevel, ?string $steamId, string $passwordHash): void
    {
        if ($acclevel === 0) {
            DB::table('hlstats_Admins')->where('username', $username)->delete();
            return;
        }

        $values = [
            'steam_id' => $steamId ?: null,
            'accessLevel' => $acclevel >= 100 ? 'superadmin' : 'admin',
        ];

        if (DB::table('hlstats_Admins')->where('username', $username)->exists()) {
            DB::table('hlstats_Admins')->where('username', $username)->update($values);
        } else {
            DB::table('hlstats_Admins')->insert($values + ['username' => $username, 'password' => $passwordHash]);
        }
    }

    public function destroy(string $username)
    {
        DB::table('hlstats_Users')->where('username', $username)->delete();
        // Also remove from hlstats_Admins if migrated
        DB::table('hlstats_Admins')->where('username', $username)->delete();
        return redirect()->route('admin.admin-users.index')->with('success', 'User deleted.');
    }
}
