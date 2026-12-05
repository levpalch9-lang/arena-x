<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeamController extends Controller
{
    private const MAX_ROSTER_SIZE = 10;

    public function index(Request $request): View
    {
        $teams = $request->user()->teams()->with(['captain', 'members'])->get();

        return view('teams.index', compact('teams'));
    }

    public function create(): View
    {
        return view('teams.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_if($user->teams()->exists(), 422, 'Сначала выйди из текущей команды, чтобы создать новую.');

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:80', 'unique:teams,name'],
            'tag' => ['required', 'string', 'min:2', 'max:12', 'alpha_dash', 'unique:teams,tag'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $team = DB::transaction(function () use ($user, $data): Team {
            $team = Team::create($data + ['captain_id' => $user->id]);
            $team->members()->attach($user->id, [
                'member_role' => 'captain',
                'joined_at' => now(),
            ]);

            if ($user->role === 'player') {
                $user->update(['role' => 'captain']);
            }

            return $team;
        });

        return redirect()->route('teams.index')->with('success', 'Команда '.$team->name.' создана.');
    }

    public function addMember(Request $request, Team $team): RedirectResponse
    {
        abort_unless($request->user()->isAdmin() || $team->captain_id === $request->user()->id, 403);

        $data = $request->validate([
            'member' => ['required', 'string', 'max:190'],
        ]);

        $member = User::query()
            ->where('email', $data['member'])
            ->orWhere('nickname', $data['member'])
            ->first();

        if (! $member) {
            return back()->withErrors(['member' => 'Игрок с таким email или никнеймом не найден.']);
        }

        return DB::transaction(function () use ($team, $member): RedirectResponse {
            $lockedTeam = Team::query()->lockForUpdate()->findOrFail($team->id);

            if ($lockedTeam->members()->whereKey($member->id)->exists()) {
                return back()->withErrors(['member' => 'Этот игрок уже состоит в команде.']);
            }

            if ($member->teams()->exists()) {
                return back()->withErrors(['member' => 'Игрок уже состоит в другой команде. Сначала он должен покинуть её.']);
            }

            if ($member->role !== 'player') {
                return back()->withErrors(['member' => 'В состав можно добавить только игрока без роли капитана или организатора.']);
            }

            if ($lockedTeam->members()->count() >= self::MAX_ROSTER_SIZE) {
                return back()->withErrors(['member' => 'В команде уже максимальный состав — '.self::MAX_ROSTER_SIZE.' человек.']);
            }

            $lockedTeam->members()->attach($member->id, [
                'member_role' => 'player',
                'joined_at' => now(),
            ]);

            return back()->with('success', 'Игрок '.$member->nickname.' добавлен в состав.');
        });
    }

    public function removeMember(Request $request, Team $team, User $member): RedirectResponse
    {
        abort_unless($request->user()->isAdmin() || $team->captain_id === $request->user()->id, 403);
        abort_if($member->id === $team->captain_id, 422, 'Капитана нельзя удалить из команды.');

        if (! $team->members()->whereKey($member->id)->exists()) {
            return back()->withErrors(['member' => 'Игрок не состоит в этой команде.']);
        }

        $team->members()->detach($member->id);

        return back()->with('success', 'Игрок удалён из состава.');
    }
}
