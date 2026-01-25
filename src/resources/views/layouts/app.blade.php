<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Market App</title>
  <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}">
  <link rel="stylesheet" href="{{ asset('css/common.css') }}">
  @yield('css')
</head>

<body>
<header class="header">
  <div class="header__inner">
    <a class="header__logo" href="/">
      <img src="{{ asset('img/CoachTech_White 1.png') }}" alt="COACHTECH" class="header__logo-image">
    </a>
    @if(!Route::is('login','register'))
      <div class="header__search">
        <input type="text" class="header__search-input" placeholder="なにをお探しですか？">
      </div>
      <nav class="header-nav">
        <ul class="header-nav__list">
          @auth
          <li class="header-nav__item">
            <form class="header-nav__form" action="{{ route('logout') }}" method="post">
              @csrf
              <button class="header-nav__button">ログアウト</button>
            </form>
          </li>
          @endauth
          @guest
          <li class="header-nav__item">
              <a class="header-nav__button" href="{{ route('login') }}">ログイン</a>
          </li>
          @endguest
          <li class="header-nav__item">
            <a class="header-nav__button" href="/mypage">マイページ</a>
          </li>
          <li class="header-nav__item">
            <a class="header-nav__button header-nav__button--primary" href="{{ route('item.create') }}">出品</a>
          </li>
        </ul>
      </nav>
      @endif
  </div>
</header>


  <main>
    @yield('content')
  </main>
</body>

</html>
