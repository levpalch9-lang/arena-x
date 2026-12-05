<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __invoke(Request $request, ?string $section = null): View
    {
        $section = $section ?: 'overview';
        abort_unless(in_array($section, ['overview', 'users', 'tournaments', 'registrations', 'matches', 'games'], true), 404);
        $search = trim((string) $request->query('q', ''));
        $tournamentSearch = trim((string) $request->query('tq', ''));
        $tournamentStatus = (string) $request->query('t_status', '');
        $registrationStatus = (string) $request->query('r_status', '');

        $users = User::query()
            ->when($search !== '', function ($query) use ($search): void {
                $term = '%'.mb_strtolower($search).'%';
                $query->where(function ($where) use ($term): void {
                    $where->whereRaw('LOWER(name) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(email) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(nickname) LIKE ?', [$term]);
                });
            })
            ->latest()
            ->paginate(12, ['*'], 'users_page')
            ->withQueryString();

        $tournaments = Tournament::query()
            ->with(['game', 'organizer'])
            ->withCount(['registrations', 'matches'])
            ->when($tournamentSearch !== '', function ($query) use ($tournamentSearch): void {
                $query->where('title', 'like', '%'.$tournamentSearch.'%');
            })
            ->when(in_array($tournamentStatus, ['draft', 'published', 'registration_closed', 'ongoing', 'completed'], true),
                fn ($query) => $query->where('status', $tournamentStatus))
            ->latest()
            ->paginate(10, ['*'], 'tournaments_page')
            ->withQueryString();

        $matches = TournamentMatch::query()
            ->with(['tournament', 'teamA', 'teamB', 'winner'])
            ->latest('scheduled_at')
            ->paginate(12, ['*'], 'matches_page')
            ->withQueryString();

        $registrations = Registration::query()
            ->with(['tournament.game', 'team', 'user'])
            ->when(in_array($registrationStatus, ['pending', 'accepted', 'rejected'], true),
                fn ($query) => $query->where('status', $registrationStatus))
            ->latest()
            ->paginate(12, ['*'], 'registrations_page')
            ->withQueryString();

        return view('admin.index', [
            'section' => $section,
            'usersCount' => User::count(),
            'playersCount' => User::where('role', 'player')->count(),
            'captainsCount' => User::where('role', 'captain')->count(),
            'organizersCount' => User::where('role', 'organizer')->count(),
            'adminsCount' => User::where('role', 'admin')->count(),
            'teamsCount' => Team::count(),
            'tournamentsCount' => Tournament::count(),
            'activeTournamentsCount' => Tournament::whereIn('status', ['published', 'registration_closed', 'ongoing'])->count(),
            'draftTournamentsCount' => Tournament::where('status', 'draft')->count(),
            'completedTournamentsCount' => Tournament::where('status', 'completed')->count(),
            'matchesCount' => TournamentMatch::count(),
            'upcomingMatchesCount' => TournamentMatch::where('status', 'scheduled')->count(),
            'completedMatchesCount' => TournamentMatch::where('status', 'completed')->count(),
            'pendingCount' => Registration::where('status', 'pending')->count(),
            'acceptedCount' => Registration::where('status', 'accepted')->count(),
            'rejectedCount' => Registration::where('status', 'rejected')->count(),
            'gamesCount' => Game::count(),
            'games' => Game::query()->withCount('tournaments')->orderBy('name')->get(),
            'users' => $users,
            'userSearch' => $search,
            'tournaments' => $tournaments,
            'tournamentSearch' => $tournamentSearch,
            'tournamentStatus' => $tournamentStatus,
            'registrations' => $registrations,
            'matches' => $matches,
            'registrationStatus' => $registrationStatus,
        ]);
    }

    public function storeGame(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100', 'unique:games,name'],
            'short_name' => ['nullable', 'string', 'max:30'],
            'slug' => ['required', 'string', 'max:120', 'alpha_dash', 'unique:games,slug'],
            'cover_url' => ['nullable', 'url', 'max:2000'],
        ]);

        Game::create($data + ['is_active' => true]);

        return back()->with('success', 'Игровая дисциплина добавлена.');
    }

    public function updateGame(Request $request, Game $game): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100', Rule::unique('games', 'name')->ignore($game->id)],
            'short_name' => ['nullable', 'string', 'max:30'],
            'slug' => ['required', 'string', 'max:120', 'alpha_dash', Rule::unique('games', 'slug')->ignore($game->id)],
            'cover_url' => ['nullable', 'url', 'max:2000'],
        ]);

        $game->update($data);

        return back()->with('success', 'Дисциплина обновлена.');
    }

    public function toggleGame(Game $game): RedirectResponse
    {
        $game->update(['is_active' => ! $game->is_active]);

        return back()->with('success', $game->is_active
            ? 'Дисциплина снова доступна для новых турниров.'
            : 'Дисциплина скрыта из выбора новых турниров. Существующие турниры сохранены.');
    }

    public function toggleSuspension(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->id === $user->id, 422, 'Нельзя ограничить собственный аккаунт.');

        if ($user->role === 'admin' && ! $user->is_suspended) {
            abort_if(
                User::query()->where('role', 'admin')->where('is_suspended', false)->count() <= 1,
                422,
                'Нельзя заблокировать последнего активного администратора.'
            );
        }

        $user->update(['is_suspended' => ! $user->is_suspended]);

        return back()->with('success', $user->is_suspended
            ? 'Аккаунт временно заблокирован. Активные сессии будут завершены при следующем запросе.'
            : 'Доступ к аккаунту восстановлен.');
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->id === $user->id, 422, 'Нельзя изменить собственную роль из этой панели.');

        $data = $request->validate([
            'role' => ['required', Rule::in(['player', 'captain', 'organizer', 'admin'])],
        ]);

        $user->update(['role' => $data['role']]);

        return back()->with('success', 'Роль пользователя '.$user->nickname.' обновлена.');
    }
}
