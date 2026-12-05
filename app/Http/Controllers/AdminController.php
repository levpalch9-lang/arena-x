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
    public function __invoke(Request $request): View
    {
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
