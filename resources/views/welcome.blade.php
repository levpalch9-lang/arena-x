<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111210">
    <meta name="description" content="ARENA X — турнирная платформа для игроков, команд и организаторов.">
    <title>ARENA X — Турнирная платформа</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/arena-x.css?v=4">
    <link rel="stylesheet" href="/css/arena-system.css?v=4">
    <link rel="stylesheet" href="/css/arena-refresh.css?v=3">
</head>
<body>
<div class="site-shell">
    <header class="topbar">
        <a class="brand" href="{{ route('home') }}" aria-label="ARENA X — главная">
            <span class="brand-symbol">A<span>/</span>X</span><span class="brand-name">ARENA <i>X</i></span>
        </a>
        <nav class="main-nav" aria-label="Главная навигация">
            <a href="{{ route('tournaments.index') }}">Турниры</a>
            <a href="#disciplines">Дисциплины</a>
            <a href="#match-center">Матчи</a>
            <a href="#about">О платформе</a>
        </nav>
        <div class="top-actions">
            @auth
                <a class="button button-outline" href="{{ route('profile.edit') }}">Мой профиль</a>
                @if(auth()->user()->isAdmin())
                    <a class="button button-outline" href="{{ route('admin.index') }}">Администрирование</a>
                @else
                    <a class="button button-outline" href="{{ route('dashboard') }}">Мой кабинет</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="button button-text" type="submit">Выйти</button></form>
            @else
                <a class="button button-text" href="{{ route('login') }}">Войти</a>
                <a class="button button-solid" href="{{ route('register') }}">Создать аккаунт <span>↗</span></a>
            @endauth
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="hero-main">
                <div class="eyebrow"><span class="eyebrow-line"></span> ТУРНИРЫ. / НЕЗАВИСИМАЯ ПЛАТФОРМА <span class="eyebrow-index">01 — 04</span></div>
                <h1>Игра решает.<br><em>История остаётся.</em></h1>
                <span class="sr-only">Турниры.</span>
                <p class="hero-lead">Турниры, команды и матчи — в одной системе. Собирай состав, проходи сетку и доказывай результат на сервере, а не на словах.</p>
                <div class="hero-cta">
                    <a class="button button-solid button-large" href="{{ route('tournaments.index') }}">Смотреть турниры <span>↗</span></a>
                    @guest<a class="button button-outline button-large" href="{{ route('register') }}">Стать участником</a>@else<a class="button button-outline button-large" href="{{ route('dashboard') }}">Открыть кабинет</a>@endguest
                </div>
                <div class="hero-stats">
                    <div><strong>{{ $stats['tournaments'] }}</strong><span>ТУРНИРОВ</span></div>
                    <div><strong>{{ $stats['teams'] }}</strong><span>КОМАНД</span></div>
                    <div><strong>{{ $stats['matches'] }}</strong><span>МАТЧЕЙ</span></div>
                    <p>СЕЗОН <b>2026 / 27</b></p>
                </div>
            </div>
            <div class="hero-visual">
                <div class="visual-image" role="img" aria-label="Киберспортивная арена и игрок за компьютером"></div>
                <div class="visual-top"><span>AX — COMPETITIVE PLATFORM</span><span>EST. 2026</span></div>
                <div class="visual-bottom"><span class="visual-number">01</span><div><span class="visual-label">THE COMPETITION STARTS HERE</span><h2>Earn your<br>place.</h2></div></div>
                <div class="visual-caption">СОРЕВНУЙСЯ НА РАВНЫХ. ИГРАЙ ДО КОНЦА.</div>
            </div>
        </section>

        <section class="section-block" id="disciplines">
            <div class="section-heading">
                <div><span class="section-index">01 / DISCIPLINES</span><h2>Выбери дисциплину<span class="heading-period">.</span></h2></div>
                <p>Игры, в которых встречаются сильнейшие.</p>
            </div>
            <div class="discipline-list">
                @forelse($games as $game)
                    <a class="discipline-row" href="{{ route('tournaments.index', ['game' => $game->slug]) }}">
                        <span class="discipline-no">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <strong>{{ $game->name }}</strong>
                        <span class="discipline-type">COMPETITIVE</span>
                        <span class="row-arrow">↗</span>
                    </a>
                @empty
                    <div class="empty-state">Игровые дисциплины скоро появятся.</div>
                @endforelse
            </div>
        </section>

        <section class="section-block" id="tournaments">
            <div class="section-heading">
                <div><span class="section-index">02 / OPEN REGISTRATION</span><h2>Ближайшие турниры<span class="heading-period">.</span></h2></div>
                <a class="text-link" href="{{ route('tournaments.index') }}">Все турниры <span>↗</span></a>
            </div>
            <div class="tournament-list">
                @forelse($featuredTournaments as $tournament)
                    <a class="tournament-row" href="{{ route('tournaments.show', $tournament) }}">
                        <div class="tournament-art" data-game="{{ $tournament->game->short_name ?? $tournament->game->name ?? 'ARENA X' }}">
                            <img src="{{ $tournament->cover_url ?: $tournament->game->cover_url }}" alt="Обложка турнира {{ $tournament->title }}" loading="lazy" decoding="async" onerror="this.parentElement.classList.add('art-fallback');this.remove()">
                            <span>{{ $tournament->game->short_name ?? $tournament->game->name }}</span>
                        </div>
                        <div class="tournament-info">
                            <div class="tournament-meta"><span>{{ $tournament->format === 'single_elimination' ? 'SINGLE ELIMINATION' : strtoupper(str_replace('_', ' ', $tournament->format)) }}</span><span class="status-mark">{{ $tournament->status === 'ongoing' ? '● LIVE' : '● REGISTRATION' }}</span></div>
                            <h3>{{ $tournament->title }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($tournament->description ?: 'Открой страницу соревнования, чтобы узнать детали.', 120) }}</p>
                            <div class="tournament-facts"><span>{{ $tournament->starts_at?->format('d.m.Y') ?? 'Дата уточняется' }}</span><span>{{ $tournament->participants_count }} / {{ $tournament->max_participants }} СЛОТОВ</span></div>
                        </div>
                        <span class="tournament-arrow">↗</span>
                    </a>
                @empty
                    <div class="empty-state">Опубликованные турниры появятся здесь после создания организатором.</div>
                @endforelse
            </div>
        </section>

        <section class="section-block" id="match-center">
            <div class="section-heading">
                <div><span class="section-index">03 / MATCH CENTER</span><h2>Ближайшие матчи<span class="heading-period">.</span></h2></div>
                <p>Следи за расписанием и результатами.</p>
            </div>
            <div class="match-table">
                @forelse($nextMatches as $match)
                    <a class="match-row" href="{{ route('tournaments.show', $match->tournament) }}">
                        <span class="match-time">{{ $match->scheduled_at?->format('d.m · H:i') ?? 'TBA' }}</span>
                        <span class="match-teams">{{ $match->teamA->name ?? 'TBD' }} <i>VS</i> {{ $match->teamB->name ?? 'TBD' }}</span>
                        <span class="match-event">{{ $match->tournament->game->short_name ?? 'ESPORTS' }} / {{ $match->tournament->title }}</span>
                        <span class="match-status">{{ $match->status === 'live' ? 'LIVE' : 'UPCOMING' }}</span>
                        <span class="row-arrow">↗</span>
                    </a>
                @empty
                    <div class="empty-state">Матчи появятся после публикации расписания организаторами.</div>
                @endforelse
            </div>
        </section>

        <section class="about-band" id="about">
            <div class="about-title"><span class="section-index">04 / THE PROCESS</span><h2>От первого клика<br>до последнего раунда.</h2></div>
            <div class="about-steps">
                <article><span>01</span><h3>Создай профиль</h3><p>Зарегистрируйся и укажи свой игровой никнейм.</p></article>
                <article><span>02</span><h3>Собери команду</h3><p>Создай состав, пригласи игроков и подай заявку.</p></article>
                <article><span>03</span><h3>Играй на победу</h3><p>Следи за сеткой, расписанием и результатами матчей.</p></article>
            </div>
        </section>
    </main>
    <footer class="site-footer"><a class="brand brand-footer" href="{{ route('home') }}"><span class="brand-symbol">A<span>/</span>X</span><span class="brand-name">ARENA <i>X</i></span></a><span>ПЛАТФОРМА ЛОКАЛЬНЫХ КИБЕРСПОРТИВНЫХ ТУРНИРОВ</span><span>© 2026 ARENA X</span></footer>
</div>
<script>
(() => {
    const targets = document.querySelectorAll('.section-block, .about-band');
    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        targets.forEach(el => el.classList.add('is-visible'));
        return;
    }
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
        if (entry.isIntersecting) { entry.target.classList.add('is-visible'); observer.unobserve(entry.target); }
    }), { threshold: .08 });
    targets.forEach(el => observer.observe(el));
})();
</script>
</body>
</html>
