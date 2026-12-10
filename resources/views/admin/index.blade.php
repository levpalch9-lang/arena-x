<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#111210">
<title>Control Center — ARENA X</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--a-bg:#111210;--a-surface:#191a16;--a-surface2:#20211c;--a-line:#34352f;--a-text:#e9e7df;--a-muted:#99988f;--a-accent:#c66b48;--a-soft:#df9271}
*{box-sizing:border-box}body{margin:0;background:var(--a-bg);color:var(--a-text);font:13px/1.55 Manrope,Arial,sans-serif}.admin{min-height:100vh;display:grid;grid-template-columns:236px minmax(0,1fr)}a{color:inherit;text-decoration:none}
.sidebar{position:sticky;top:0;height:100vh;background:#151612;border-right:1px solid var(--a-line);padding:24px 16px;display:flex;flex-direction:column}.brand{display:flex;align-items:center;gap:12px;padding:0 9px 23px;border-bottom:1px solid var(--a-line);font-weight:800;font-size:15px;letter-spacing:.14em}.brand em{font-style:normal;color:var(--a-soft)}.mark{width:29px;height:29px;border:1px solid var(--a-accent);display:grid;place-items:center;color:var(--a-soft);font:10px var(--mono,monospace);transform:rotate(-45deg)}.mark span{transform:rotate(45deg)}.side-label{margin:27px 10px 9px;color:#77776d;font:9px 'DM Mono',monospace;letter-spacing:.14em}.side-link{display:flex;align-items:center;gap:11px;padding:11px 10px;margin:2px 0;border:1px solid transparent;color:#b1afa5;font-size:11px;transition:.2s}.side-link:hover,.side-link.active{background:#211b17;border-color:#654331;color:var(--a-soft)}.side-icon{width:16px;color:var(--a-soft);font-size:14px;text-align:center}.side-bottom{margin-top:auto;border-top:1px solid var(--a-line);padding-top:13px}
.main{min-width:0;padding:0 34px 60px}.topbar{height:68px;border-bottom:1px solid var(--a-line);display:flex;align-items:center;justify-content:space-between;color:var(--a-muted);font:9px 'DM Mono',monospace;letter-spacing:.08em}.top-right{display:flex;align-items:center;gap:15px}.top-right a{font:11px Manrope,sans-serif;color:var(--a-text)}.top-right form{margin:0}.avatar{width:29px;height:29px;display:grid;place-items:center;border:1px solid #654331;color:var(--a-soft);font:11px Manrope,sans-serif}.logout{padding:7px 10px;border:1px solid #55564e;background:transparent;color:var(--a-text);font-size:10px}
.content{max-width:1320px;margin:0 auto}.page-head{display:flex;align-items:flex-end;justify-content:space-between;gap:25px;padding:37px 0 24px}.eyebrow,.section-code{color:var(--a-soft);font:9px 'DM Mono',monospace;letter-spacing:.13em}.page-head h1{font-size:34px;letter-spacing:-.07em;margin:8px 0 4px}.page-head p{margin:0;color:var(--a-muted);font-size:11px}.head-actions{display:flex;gap:8px}.btn{display:inline-flex;align-items:center;justify-content:center;min-height:37px;padding:0 13px;border:1px solid #55564e;background:transparent;color:var(--a-text);font-size:10px;font-weight:700}.btn.primary{background:var(--a-accent);border-color:var(--a-accent);color:#17130f}.btn:hover{border-color:var(--a-soft);color:var(--a-soft)}.btn.primary:hover{background:var(--a-soft);color:#17130f}
.flash{padding:11px 14px;border:1px solid #654331;background:#211b17;color:#e9c2ad;margin:0 0 15px;font-size:11px}.flash.error{border-color:#713b3b;background:#241719;color:#ffaaaa}
.stats{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:9px;margin-bottom:26px}.stat{padding:16px;background:var(--a-surface);border:1px solid var(--a-line);min-width:0}.stat small{display:block;color:var(--a-muted);font:8px 'DM Mono',monospace;letter-spacing:.1em}.stat strong{display:block;font-size:28px;letter-spacing:-.06em;margin-top:8px}.stat span{font-size:9px;color:var(--a-soft)}
.section{margin:0 0 17px;border:1px solid var(--a-line);background:var(--a-surface);min-width:0}.section-head{display:flex;justify-content:space-between;align-items:center;gap:15px;padding:15px 17px;border-bottom:1px solid var(--a-line)}.section-head h2{margin:4px 0 0;font-size:14px;letter-spacing:-.03em}.section-head p{margin:0;color:var(--a-muted);font-size:10px}.section-tools{display:flex;gap:7px;align-items:center;flex-wrap:wrap}
.filters{display:flex;gap:7px;align-items:center;flex-wrap:wrap;padding:12px 15px;border-bottom:1px solid var(--a-line)}.filters input,.filters select{height:34px;min-width:140px;padding:0 10px;border:1px solid #484940;background:#151612;color:var(--a-text);font:10px Manrope,sans-serif}.filters input[type=search]{min-width:220px}.filters button{height:34px;padding:0 12px;border:1px solid var(--a-accent);background:var(--a-accent);color:#17130f;font-size:10px;font-weight:800}
.table-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse;text-align:left;white-space:nowrap}th{padding:11px 14px;color:#85857c;border-bottom:1px solid var(--a-line);font:8px 'DM Mono',monospace;letter-spacing:.1em}td{padding:12px 14px;border-bottom:1px solid #292a25;font-size:10px;vertical-align:middle}tbody tr:last-child td{border-bottom:0}tbody tr:hover{background:#ffffff04}.primary-text{font-size:11px;font-weight:800}.secondary{display:block;color:var(--a-muted);font-size:9px;margin-top:3px}.tag{display:inline-flex;padding:4px 7px;border:1px solid #654331;color:var(--a-soft);font:8px 'DM Mono',monospace;letter-spacing:.05em}.tag.neutral{border-color:#484940;color:#aaa99f}.tag.good{border-color:#654331;color:#df9271}.tag.bad{border-color:#70403b;color:#d9958d}
.inline-form{display:flex;align-items:center;gap:5px}.inline-form select,.inline-form input{height:30px;max-width:150px;padding:0 7px;border:1px solid #484940;background:#151612;color:var(--a-text);font:9px Manrope,sans-serif}.mini-btn{height:30px;padding:0 9px;border:1px solid #55564e;background:transparent;color:var(--a-text);font-size:9px;cursor:pointer}.mini-btn.accent{background:var(--a-accent);border-color:var(--a-accent);color:#17130f;font-weight:800}.actions{display:flex;gap:5px;align-items:center}.empty{padding:22px 15px;color:var(--a-muted);font-size:11px}.pagination{padding:12px 15px;border-top:1px solid var(--a-line);font-size:10px;color:var(--a-muted)}.pagination nav{display:flex;justify-content:center;gap:7px}.pagination a,.pagination span{padding:5px 8px;border:1px solid var(--a-line)}
.grid-two{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:15px}.role-select{min-width:115px!important}.quick-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:8px;padding:13px}.quick-link{padding:12px;border:1px solid var(--a-line);font-size:10px;transition:border-color .2s}.quick-link:hover{border-color:var(--a-accent)}.quick-link b{display:block;color:var(--a-soft);font:8px 'DM Mono',monospace;margin-bottom:6px}
@media(max-width:1050px){.stats{grid-template-columns:repeat(3,1fr)}.grid-two{grid-template-columns:1fr}}
@media(max-width:720px){.admin{display:block}.sidebar{position:relative;height:auto;padding:14px 15px;border-right:0;border-bottom:1px solid var(--a-line)}.brand{padding-bottom:12px;border:0}.side-label,.side-bottom{display:none}.sidebar nav{display:flex;overflow-x:auto;gap:4px;padding-top:7px}.side-link{white-space:nowrap;padding:8px}.main{padding:0 14px 35px}.topbar{height:54px}.top-right>span,.top-right>a{display:none}.page-head{padding:25px 0 17px;align-items:flex-start;flex-direction:column}.page-head h1{font-size:29px}.stats{grid-template-columns:repeat(2,1fr)}.stat strong{font-size:23px}.section-head{align-items:flex-start;flex-direction:column}.filters input[type=search]{min-width:0;flex:1}.filters input,.filters select{flex:1;min-width:0}.inline-form{flex-wrap:wrap}.inline-form select{max-width:100%}}
@media(prefers-reduced-motion:reduce){*,*:before,*:after{transition-duration:.01ms!important}}
</style>
<link rel="stylesheet" href="/css/arena-x.css?v=4">
    <link rel="stylesheet" href="/css/arena-system.css?v=4">
</head>
<body>
<div class="admin">
<aside class="sidebar">
<a class="brand" href="/" aria-label="ARENA X — главная"><span class="brand-symbol">A<span>/</span>X</span><span class="brand-name">ARENA <i>X</i></span></a>
<div class="side-label">CONTROL CENTER</div>
<nav>
<a class="side-link {{ $section === 'overview' ? 'active' : '' }}" href="{{ route('admin.index') }}"><span class="side-icon">▦</span>Обзор</a>
<a class="side-link {{ $section === 'users' ? 'active' : '' }}" href="{{ route('admin.section', 'users') }}"><span class="side-icon">◎</span>Пользователи</a>
<a class="side-link {{ $section === 'tournaments' ? 'active' : '' }}" href="{{ route('admin.section', 'tournaments') }}"><span class="side-icon">⌁</span>Турниры</a>
<a class="side-link {{ $section === 'registrations' ? 'active' : '' }}" href="{{ route('admin.section', 'registrations') }}"><span class="side-icon">◇</span>Заявки</a>
<a class="side-link {{ $section === 'matches' ? 'active' : '' }}" href="{{ route('admin.section', 'matches') }}"><span class="side-icon">▤</span>Матчи</a>
<a class="side-link {{ $section === 'games' ? 'active' : '' }}" href="{{ route('admin.section', 'games') }}"><span class="side-icon">◈</span>Дисциплины</a>
</nav>
<div class="side-bottom"><a class="side-link" href="{{ route('profile.edit') }}">Настройки профиля</a><a class="side-link" href="{{ route('dashboard') }}">Личный кабинет</a><a class="side-link" href="{{ route('home') }}">Открыть сайт ↗</a></div>
</aside>
<div class="main">
<header class="topbar"><span>ARENA X / PLATFORM OPERATIONS</span><div class="top-right"><a href="{{ route('profile.edit') }}">Профиль</a><span>ADMIN · {{ auth()->user()->nickname }}</span><span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->nickname,0,1)) }}</span><form method="POST" action="{{ route('logout') }}">@csrf<button class="logout" type="submit">Выйти</button></form></div></header>
<main class="content">
@php($pageTitles = ['overview' => ['SYSTEM OVERVIEW / 01', 'Центр управления', 'Операционная сводка платформы ARENA X.'], 'users' => ['ACCOUNTS / 02', 'Пользователи', 'Управление аккаунтами, ролями и доступом.'], 'tournaments' => ['COMPETITIONS / 03', 'Турниры', 'Публикация и контроль турнирной сетки.'], 'registrations' => ['APPLICATIONS / 04', 'Заявки участников', 'Проверка заявок и решения организаторов.'], 'matches' => ['MATCH OPERATIONS / 05', 'Матчи и результаты', 'Расписание, результаты и ход соревнований.'], 'games' => ['GAME CATALOGUE / 06', 'Игровые дисциплины', 'Каталог игр и изображения для турниров.']])
@php($page = $pageTitles[$section])
<section class="page-head"><div><div class="eyebrow">{{ $page[0] }}</div><h1>{{ $page[1] }}</h1><p>{{ $page[2] }}</p></div><div class="head-actions"><a class="btn" href="{{ route('tournaments.index') }}">Публичный каталог ↗</a><a class="btn primary" href="{{ route('organizer.tournaments.create') }}">+ Создать турнир</a></div></section>
@if(session('success'))<div class="flash">{{ session('success') }}</div>@endif
@if($errors->any())<div class="flash error">{{ $errors->first() }}</div>@endif

@if($section === 'overview')
<section class="stats">
<div class="stat"><small>ПОЛЬЗОВАТЕЛИ</small><strong>{{ $usersCount }}</strong><span>{{ $playersCount }} игроков · {{ $captainsCount }} капитанов</span></div>
<div class="stat"><small>ТУРНИРЫ</small><strong>{{ $tournamentsCount }}</strong><span>{{ $activeTournamentsCount }} активных · {{ $draftTournamentsCount }} черновиков</span></div>
<div class="stat"><small>КОМАНДЫ</small><strong>{{ $teamsCount }}</strong><span>{{ $gamesCount }} игровых дисциплин</span></div>
<div class="stat"><small>ЗАЯВКИ</small><strong>{{ $pendingCount }}</strong><span>{{ $acceptedCount }} одобрено · {{ $rejectedCount }} отклонено</span></div>
<div class="stat"><small>МАТЧИ</small><strong>{{ $matchesCount }}</strong><span>{{ $upcomingMatchesCount }} запланировано · {{ $completedMatchesCount }} завершено</span></div>
</section>
@endif

@if($section === 'users')
<section class="section" id="users">
<div class="section-head"><div><div class="section-code">01 / ACCOUNTS</div><h2>Пользователи и доступы</h2></div><p>{{ $usersCount }} аккаунтов в системе · {{ $adminsCount }} администраторов · {{ $organizersCount }} организаторов</p></div>
<form class="filters" method="GET" action="{{ route('admin.section', 'users') }}"><input type="search" name="q" value="{{ $userSearch }}" placeholder="Имя, email или игровой ник"><button type="submit">Найти пользователя</button>@if($userSearch)<a class="btn" href="{{ route('admin.section', 'users') }}">Сбросить</a>@endif</form>
<div class="table-wrap"><table><thead><tr><th>АККАУНТ</th><th>РОЛЬ</th><th>ЗАРЕГИСТРИРОВАН</th><th>СТАТУС</th><th>ИЗМЕНИТЬ РОЛЬ</th><th>ДОСТУП</th></tr></thead><tbody>
@forelse($users as $user)<tr><td><span class="primary-text">{{ $user->nickname ?: $user->name }}</span><span class="secondary">{{ $user->name }} · {{ $user->email }}</span></td><td><span class="tag neutral">{{ ['player'=>'PLAYER','captain'=>'CAPTAIN','organizer'=>'ORGANIZER','admin'=>'ADMIN'][$user->role] ?? $user->role }}</span></td><td>{{ $user->created_at?->format('d.m.Y') ?? '—' }}</td><td><span class="tag {{ $user->is_suspended ? 'bad' : 'good' }}">{{ $user->is_suspended ? 'SUSPENDED' : 'ACTIVE' }}</span></td><td>@if($user->id !== auth()->id())<form class="inline-form" method="POST" action="{{ route('admin.users.role', $user) }}">@csrf @method('PATCH')<select class="role-select" name="role" aria-label="Роль пользователя">@foreach(['player'=>'Игрок','captain'=>'Капитан','organizer'=>'Организатор','admin'=>'Администратор'] as $role=>$label)<option value="{{ $role }}" @selected($user->role === $role)>{{ $label }}</option>@endforeach</select><button class="mini-btn accent" type="submit">Сохранить</button></form>@else<span class="secondary">Текущий аккаунт</span>@endif</td><td>@if($user->id !== auth()->id())<form method="POST" action="{{ route('admin.users.suspension',$user) }}">@csrf @method('PATCH')<button class="mini-btn {{ $user->is_suspended ? 'accent' : '' }}" type="submit">{{ $user->is_suspended ? 'Восстановить' : 'Заблокировать' }}</button></form>@else<span class="secondary">Защищён</span>@endif</td></tr>@empty<tr><td colspan="6" class="empty">Пользователи не найдены.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $users->links() }}</div>
</section>
@endif

@if($section === 'tournaments')
<section class="section" id="tournaments">
<div class="section-head"><div><div class="section-code">02 / COMPETITIONS</div><h2>Управление турнирами</h2></div><a class="btn primary" href="{{ route('organizer.tournaments.create') }}">+ Новый турнир</a></div>
<form class="filters" method="GET" action="{{ route('admin.section', 'tournaments') }}"><input type="search" name="tq" value="{{ $tournamentSearch }}" placeholder="Название турнира"><select name="t_status"><option value="">Все статусы</option>@foreach(['draft'=>'Черновик','published'=>'Опубликован','registration_closed'=>'Регистрация закрыта','ongoing'=>'Идёт','completed'=>'Завершён'] as $value=>$label)<option value="{{ $value }}" @selected($tournamentStatus === $value)>{{ $label }}</option>@endforeach</select><button type="submit">Применить</button>@if($tournamentSearch || $tournamentStatus)<a class="btn" href="{{ route('admin.section', 'tournaments') }}">Сбросить</a>@endif</form>
<div class="table-wrap"><table><thead><tr><th>ТУРНИР</th><th>ОРГАНИЗАТОР</th><th>ЗАЯВКИ</th><th>МАТЧИ</th><th>СТАТУС</th><th>УПРАВЛЕНИЕ</th></tr></thead><tbody>
@forelse($tournaments as $tournament)
<tr><td><a class="primary-text" href="{{ route('tournaments.show',$tournament) }}">{{ $tournament->title }}</a><span class="secondary">{{ $tournament->game->short_name ?? $tournament->game->name }} · {{ $tournament->format }}</span></td><td>{{ $tournament->organizer->nickname ?? $tournament->organizer->name ?? '—' }}</td><td>{{ $tournament->registrations_count }} / {{ $tournament->max_participants }}</td><td>{{ $tournament->matches_count }}</td><td><span class="tag">{{ ['draft'=>'DRAFT','published'=>'OPEN','registration_closed'=>'CLOSED','ongoing'=>'LIVE','completed'=>'DONE'][$tournament->status] ?? $tournament->status }}</span></td><td>
<form class="inline-form" method="POST" action="{{ route('organizer.tournaments.status',$tournament) }}">@csrf @method('PATCH')
<select name="status" aria-label="Новый статус турнира">
@if($tournament->status === 'draft')<option value="published">Опубликовать</option>
@elseif($tournament->status === 'published')<option value="registration_closed">Закрыть регистрацию</option><option value="ongoing">Начать турнир</option>
@elseif($tournament->status === 'registration_closed')<option value="ongoing">Начать турнир</option>
@elseif($tournament->status === 'ongoing')<option value="completed">Завершить</option>
@else<option value="completed" selected>Завершён</option>@endif
</select>
@if($tournament->status !== 'completed')<button class="mini-btn accent" type="submit">Обновить</button>@endif
</form></td></tr>
@empty<tr><td colspan="6" class="empty">Турниры по заданным условиям не найдены.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $tournaments->links() }}</div>
</section>
@endif

@if($section === 'registrations')
<section class="section" id="registrations">
<div class="section-head"><div><div class="section-code">03 / APPLICATION REVIEW</div><h2>Заявки участников</h2><p>Заявки на модерации · полный реестр решений</p></div><p>{{ $pendingCount }} требуют решения</p></div>
<form class="filters" method="GET" action="{{ route('admin.section', 'registrations') }}"><select name="r_status"><option value="">Все заявки</option>@foreach(['pending'=>'Ожидают','accepted'=>'Приняты','rejected'=>'Отклонены'] as $value=>$label)<option value="{{ $value }}" @selected($registrationStatus === $value)>{{ $label }}</option>@endforeach</select><button type="submit">Фильтровать</button>@if($registrationStatus)<a class="btn" href="{{ route('admin.section', 'registrations') }}">Сбросить</a>@endif</form>
<div class="table-wrap"><table><thead><tr><th>УЧАСТНИК</th><th>ТУРНИР</th><th>ДАТА</th><th>СТАТУС</th><th>РЕШЕНИЕ</th></tr></thead><tbody>
@forelse($registrations as $application)
<tr><td><span class="primary-text">{{ $application->team->name ?? $application->user->nickname ?? $application->user->name ?? 'Участник' }}</span><span class="secondary">{{ $application->user->email ?? 'Командная заявка' }}</span></td><td>{{ $application->tournament->title }}</td><td>{{ $application->created_at?->format('d.m.Y H:i') }}</td><td><span class="tag {{ $application->status === 'accepted' ? 'good' : ($application->status === 'rejected' ? 'bad' : '') }}">{{ ['pending'=>'PENDING','accepted'=>'ACCEPTED','rejected'=>'REJECTED'][$application->status] ?? $application->status }}</span></td><td>@if($application->status === 'pending')<div class="actions"><form method="POST" action="{{ route('organizer.registrations.review',$application) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="accepted"><button class="mini-btn accent" type="submit">Принять</button></form><form method="POST" action="{{ route('organizer.registrations.review',$application) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="rejected"><button class="mini-btn" type="submit">Отклонить</button></form></div>@else<span class="secondary">Решение принято</span>@endif</td></tr>
@empty<tr><td colspan="5" class="empty">Заявок по выбранному фильтру нет.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $registrations->links() }}</div>
</section>
@endif

@if($section === 'matches')
<section class="section" id="matches">
<div class="section-head"><div><div class="section-code">04 / MATCH OPERATIONS</div><h2>Матчи и результаты</h2></div><p>{{ $upcomingMatchesCount }} запланировано · {{ $completedMatchesCount }} завершено</p></div>
<div class="table-wrap"><table><thead><tr><th>ПАРА</th><th>ТУРНИР / РАУНД</th><th>ДАТА / КАРТА</th><th>РЕЗУЛЬТАТ</th><th>СОСТОЯНИЕ</th><th>ДЕТАЛИ</th></tr></thead><tbody>
@forelse($matches as $match)
<tr><td><span class="primary-text">{{ $match->teamA->name ?? 'TBD' }} <span style="color:var(--a-soft)">VS</span> {{ $match->teamB->name ?? 'TBD' }}</span></td><td>{{ $match->tournament->title }}<span class="secondary">Раунд {{ $match->round_number }} · Матч {{ $match->match_number }}</span></td><td>{{ $match->scheduled_at?->format('d.m.Y H:i') ?? 'Не назначено' }}<span class="secondary">{{ $match->map_name ?: 'Карта не указана' }}</span></td><td>{{ $match->score_a !== null ? $match->score_a.' : '.$match->score_b : '—' }}<span class="secondary">{{ $match->winner->name ?? '' }}</span></td><td><span class="tag {{ $match->status === 'completed' ? 'good' : '' }}">{{ strtoupper($match->status) }}</span></td><td><details><summary style="cursor:pointer;color:var(--a-soft);font-size:10px">Управлять</summary>
<div style="position:absolute;z-index:5;right:28px;width:min(430px,82vw);padding:14px;background:#20211c;border:1px solid var(--a-line);box-shadow:0 16px 40px #0009;white-space:normal">
<a class="btn" href="{{ route('tournaments.show',$match->tournament) }}">Страница турнира ↗</a>
@if($match->status === 'scheduled')
<form method="POST" action="{{ route('organizer.matches.schedule',$match) }}" style="display:grid;grid-template-columns:1fr 1fr;gap:7px;margin-top:12px">
@csrf @method('PATCH')
<label style="font-size:9px;color:var(--a-muted)">Дата и время<input type="datetime-local" name="scheduled_at" value="{{ $match->scheduled_at?->format('Y-m-d\TH:i') }}" style="display:block;width:100%;margin-top:4px;padding:7px;background:#151612;color:var(--a-text);border:1px solid var(--a-line)"></label>
<label style="font-size:9px;color:var(--a-muted)">Карта<input name="map_name" value="{{ $match->map_name }}" placeholder="Mirage" style="display:block;width:100%;margin-top:4px;padding:7px;background:#151612;color:var(--a-text);border:1px solid var(--a-line)"></label>
<button class="mini-btn accent" type="submit" style="grid-column:1/-1">Сохранить расписание</button>
</form>
@if($match->team_a_id && $match->team_b_id)
<form method="POST" action="{{ route('organizer.matches.score',$match) }}" style="display:flex;align-items:end;gap:7px;margin-top:10px">
@csrf @method('PATCH')
<label style="font-size:9px;color:var(--a-muted)">Счёт A<input type="number" min="0" max="99" name="score_a" required style="display:block;width:65px;margin-top:4px;padding:7px;background:#151612;color:var(--a-text);border:1px solid var(--a-line)"></label>
<label style="font-size:9px;color:var(--a-muted)">Счёт B<input type="number" min="0" max="99" name="score_b" required style="display:block;width:65px;margin-top:4px;padding:7px;background:#151612;color:var(--a-text);border:1px solid var(--a-line)"></label>
<button class="mini-btn accent" type="submit">Зафиксировать результат</button>
</form>
@endif
@else<span class="secondary">Матч завершён. Результат зафиксирован.</span>@endif
</div></details></td></tr>
@empty<tr><td colspan="6" class="empty">Матчи ещё не созданы.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $matches->links() }}</div>
</section>
@endif

@if($section === 'games')
<section class="section" id="games">
<div class="section-head"><div><div class="section-code">05 / GAME CATALOGUE</div><h2>Игровые дисциплины</h2></div><p>{{ $gamesCount }} дисциплин · активные доступны при создании турниров</p></div>
<form class="filters" method="POST" action="{{ route('admin.games.store') }}">
@csrf
<input name="name" required maxlength="100" placeholder="Название игры">
<input name="short_name" maxlength="30" placeholder="Краткое название">
<input name="slug" required maxlength="120" placeholder="slug (например, counter-strike-2)">
<input name="cover_url" type="url" placeholder="URL обложки (необязательно)">
<button type="submit">Добавить дисциплину</button>
</form>
<div class="table-wrap"><table><thead><tr><th>ДИСЦИПЛИНА</th><th>SLUG</th><th>ТУРНИРЫ</th><th>СОСТОЯНИЕ</th><th>ИЗМЕНИТЬ</th><th>ДОСТУПНОСТЬ</th></tr></thead><tbody>
@forelse($games as $game)
<tr>
<td><span class="primary-text">{{ $game->name }}</span><span class="secondary">{{ $game->short_name ?: 'Без сокращения' }}</span></td>
<td><span class="tag neutral">{{ $game->slug }}</span></td>
<td>{{ $game->tournaments_count }}</td>
<td><span class="tag {{ $game->is_active ? 'good' : 'bad' }}">{{ $game->is_active ? 'ACTIVE' : 'HIDDEN' }}</span></td>
<td>
<form class="inline-form" method="POST" action="{{ route('admin.games.update',$game) }}">
@csrf @method('PATCH')
<input name="name" aria-label="Название игры" value="{{ $game->name }}" required maxlength="100">
<input name="short_name" aria-label="Краткое название" value="{{ $game->short_name }}" maxlength="30">
<input name="slug" aria-label="Slug" value="{{ $game->slug }}" required maxlength="120">
<input name="cover_url" aria-label="URL обложки" value="{{ $game->cover_url }}" placeholder="URL обложки">
<button class="mini-btn accent" type="submit">Сохранить</button>
</form>
</td>
<td><form method="POST" action="{{ route('admin.games.toggle',$game) }}">@csrf @method('PATCH')<button class="mini-btn" type="submit">{{ $game->is_active ? 'Скрыть' : 'Включить' }}</button></form></td>
</tr>
@empty<tr><td colspan="6" class="empty">Игровые дисциплины ещё не добавлены.</td></tr>@endforelse
</tbody></table></div>
<p style="padding:0 15px 13px;color:var(--a-muted);font-size:9px">Скрытие дисциплины не удаляет её турниры и результаты. Она перестаёт появляться только в форме создания новых турниров.</p>
</section>
@endif

@if($section === 'overview')
<section class="section">
<div class="section-head"><div><div class="section-code">06 / PLATFORM</div><h2>Состояние платформы</h2></div><span class="tag good">OPERATING</span></div>
<div class="quick-grid">
<a class="quick-link" href="{{ route('organizer.tournaments.create') }}"><b>01 / CREATE</b>Создать турнир</a>
<a class="quick-link" href="{{ route('tournaments.index') }}"><b>02 / PUBLIC</b>Проверить каталог</a>
<a class="quick-link" href="{{ route('profile.edit') }}"><b>03 / ACCOUNT</b>Настройки профиля</a>
<a class="quick-link" href="{{ route('home') }}"><b>04 / FRONTEND</b>Открыть главную</a>
</div>
</section>
@endif
</main>
</div>
</div>
</body>
</html>
