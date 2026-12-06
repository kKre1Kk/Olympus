<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $user->name }} — Olympus</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @include('partials.header')

    <main class="page-main">
        <section class="container" aria-labelledby="profileTitle">
            <h1 class="main-title" id="profileTitle">{{ $user->name }}</h1>
            <p class="main-subtitle">
                Username: {{ $user->username }}
            </p>

            @if (auth()->id() === $user->id)
                <section class="card p-4 mb-5">
                    <h2 class="h4">REST API — OAuth2 (Laravel Passport)</h2>
                    <p>Создай персональный токен для запросов из Postman. Он показывается один раз.</p>

                    <form action="{{ route('api-tokens.store') }}" method="POST" class="mb-3">
                        @csrf
                        <button type="submit" class="btn btn-primary">Создать API-токен</button>
                    </form>

                    @if (session('api_token'))
                        <div class="alert alert-success">
                            <p class="mb-2"><strong>Новый токен — скопируй сейчас:</strong></p>
                            <code style="overflow-wrap:anywhere;user-select:all">{{ session('api_token') }}</code>
                            <p class="mt-2 mb-0">В Postman: Authorization → Bearer Token. Не передавай токен другим людям.</p>
                        </div>
                    @endif

                    <h3 class="h5">Мои активные токены</h3>
                    @forelse ($apiTokens as $apiToken)
                        <div class="d-flex align-items-center gap-3 flex-wrap mb-2">
                            <span>{{ $apiToken->name }} ({{ $apiToken->created_at->format('d.m.Y H:i') }})</span>
                            <form action="{{ route('api-tokens.destroy', $apiToken->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Отозвать</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted">Активных токенов пока нет.</p>
                    @endforelse
                </section>
            @endif

            @if (auth()->id() !== $user->id)
                @if ($isFriend)
                    <form action="{{ route('friends.destroy', $user) }}" method="POST" class="mb-4">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">Удалить из друзей</button>
                    </form>
                @elseif ($incomingRequest)
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <form action="{{ route('friend-requests.accept', $incomingRequest) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success">Принять заявку в друзья</button>
                        </form>
                        <form action="{{ route('friend-requests.destroy', $incomingRequest) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">Отклонить заявку</button>
                        </form>
                    </div>
                @elseif ($outgoingRequest)
                    <form action="{{ route('friend-requests.destroy', $outgoingRequest) }}" method="POST" class="mb-4">
                        @csrf
                        @method('DELETE')
                        <span class="text-muted me-2">Заявка отправлена, ожидается ответ.</span>
                        <button type="submit" class="btn btn-outline-secondary">Отменить заявку</button>
                    </form>
                @else
                    <form action="{{ route('friends.store', $user) }}" method="POST" class="mb-4">
                        @csrf
                        <button type="submit" class="btn btn-primary">Отправить заявку в друзья</button>
                    </form>
                @endif
            @endif

            <section class="mb-5" aria-labelledby="friendsTitle">
                <h2 class="h3 mb-3" id="friendsTitle">Друзья ({{ $friends->count() }})</h2>
                @forelse ($friends as $friend)
                    <a href="{{ route('users.show', $friend) }}"
                       class="badge bg-primary text-decoration-none me-2 mb-2 p-2">
                        {{ $friend->name }} ({{ $friend->username }})
                    </a>
                @empty
                    <p class="text-muted">Пока нет друзей.</p>
                @endforelse
            </section>

            <h2 class="h3 mb-4">Объекты пользователя</h2>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
                @forelse ($gods as $god)
                    <x-god-card :god="$god" variant="profile" />
                @empty
                    <div class="col-12">
                        <p>У пользователя пока нет объектов.</p>
                    </div>
                @endforelse
            </div>

        </section>
    </main>

    @include('partials.footer')
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
