<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kaushan+Script&family=Kumbh+Sans:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="@yield('css')">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
</head>
<body>
<div class="headerr">
    <div class="container">
        <div class="header">
            <div class="header1">
                <i class="fa-solid fa-phone"></i>
                <div class="header1__phone">+7 @yield('phone')</div>
                <button type="button" class="btn header1__phone" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                    Заказать звонок
                </button>
            </div>
            <div class="header2">
                <i class="fa-solid fa-location-dot"></i>
                <div class="header2__text">@yield('address')</div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Заказать звонок</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="/review/check2" method="post">
                    @csrf
                    <div class="form__input">
                        <div class="form-floating mb-3 form__inputs" >
                            <input type="text" name="name" class="form-control" id="floatingInput" placeholder="name@example.com">
                            <label for="floatingInput">Имя: </label>
                        </div>
                        <div class="form-floating mb-3 form__inputs">
                            <input type="tel" name="phone" class="form-control" id="floatingPassword" placeholder="Password">
                            <label for="floatingPassword">Ваш телефон:</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                        <button type="submit" class="btn btn-primary">Отправить</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <header>
        <div class="header__title">
            <img src="images/header/logo.png" alt="">
            <a href="{{ route('home') }}"><div class="header__name">БухСервис</div></a>
            <div class="header__suptitle">Бухгалтерские и юридические услуги для бизнеса и физических лиц</div>
        </div>
        <nav>
            <ul>
                <li>
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" type="button">
                            Компания
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('o_kompany') }}">О компании</a></li>
                            <li><a class="dropdown-item" href="{{ route('rukovodstvo') }}">Руководство</a></li>
                            <li><a class="dropdown-item" href="{{ route('partner') }}">Партнеры</a></li>
                            <li><a class="dropdown-item" href="{{ route('rekvizit') }}">Реквизиты</a></li>
                            <li><a class="dropdown-item" href="{{ route('vopros') }}">Вопрос ответ</a></li>
                        </ul>
                    </div>
                </li>
                <li>
                    <div class="dropdown">
                        <a href="{{ route('tarif') }}">
                            <button class="btn btn-secondary dropdown-toggle" type="button">Тарифы</button>
                        </a>
                        <!--                        <ul class="dropdown-menu">-->
                        <!--                            <li><a class="dropdown-item" href="#">Комплексное обслуживание</a></li>-->
                        <!--                            <li><a class="dropdown-item" href="#">Индивидуальные решения</a></li>-->
                        <!--                        </ul>-->
                    </div>
                </li>
                <li>
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" type="button">
                            Услуги
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('nastraivaem') }}">Настраиваем</a></li>
                            <li><a class="dropdown-item" href="{{ route('vostonavlivaem') }}">Восстанавливаем</a></li>
                            <li><a class="dropdown-item" href="{{ route('pomogaem') }}">Помогаем</a></li>
                            <li><a class="dropdown-item" href="{{ route('efectivnost') }}">Повышаем эффективность</a></li>
                        </ul>
                    </div>
                </li>
                <li>
                    <div class="dropdown">
                        <a href="{{ route('contact') }}">
                            <button class="btn btn-secondary dropdown-toggle" type="button">Контакты</button>
                        </a>
                    </div>
                </li>
            </ul>
        </nav>
        <a class="btn" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button" aria-controls="offcanvasExample">
            <div class="burger">
                <div class="burger__polosa"></div>
                <div class="burger__polosa"></div>
                <div class="burger__polosa"></div>
            </div>
        </a>
    </header>
</div>

<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasExampleLabel">Меню</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="accordion" id="accordionExample">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                        Компания
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        <ul>
                            <li><a class="dropdown-item" href="{{ route('o_kompany') }}">О компании</a></li>
                            <li><a class="dropdown-item" href="{{ route('rukovodstvo') }}">Руководство</a></li>
                            <li><a class="dropdown-item" href="{{ route('partner') }}">Партнеры</a></li>
                            <li><a class="dropdown-item" href="{{ route('rekvizit') }}">Реквизиты</a></li>
                            <li><a class="dropdown-item" href="{{ route('vopros') }}">Вопрос ответ</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                {{--                <h2 class="accordion-header">--}}
                {{--                    <button class="accordion-button collapsed" type="button">--}}
                <a href="{{ route('tarif') }}" class="grok5">Тарифы</a>
                {{--                    </button>--}}
                {{--                </h2>--}}
                {{--                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">--}}
                {{--                    <div class="accordion-body">--}}
                {{--                        <ul>--}}
                {{--                            <li><a class="dropdown-item" href="#">Комплексное обслуживание</a></li>--}}
                {{--                            <li><a class="dropdown-item" href="#">Индивидуальные решения</a></li>--}}
                {{--                        </ul>--}}
                {{--                    </div>--}}
                {{--                </div>--}}
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                        Услуги
                    </button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        <ul>
                            <li><a class="dropdown-item" href="{{ route('nastraivaem') }}">Настраиваем</a></li>
                            <li><a class="dropdown-item" href="{{ route('vostonavlivaem') }}">Восстанавливаем</a></li>
                            <li><a class="dropdown-item" href="{{ route('pomogaem') }}">Помогаем</a></li>
                            <li><a class="dropdown-item" href="{{ route('efectivnost') }}">Повышаем эффективность</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="accordion-item">

                <a href="{{ route('contact') }}" class="grok5">
                    Контакты
                </a>
                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    {{--                    <div class="accordion-body">--}}
                    {{--                        <ul>--}}
                    {{--                            <li><a class="dropdown-item" href="#">Настраиваем</a></li>--}}
                    {{--                            <li><a class="dropdown-item" href="#">Восстанавливаем</a></li>--}}
                    {{--                            <li><a class="dropdown-item" href="#">Помогаем</a></li>--}}
                    {{--                            <li><a class="dropdown-item" href="#">Повышаем эффективность</a></li>--}}
                    {{--                        </ul>--}}
                    {{--                    </div>--}}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="block">
        <div class="block__suptitle">@yield('path')</div>
        <div class="block__title">@yield('title')</div>
        @yield('menu')
        <div class="block__photo">
            <img src="images/photo.png">
        </div>
    </div>

    <div class="content">
        @yield('content')
    </div>
</div>

<footer>
    <div class="container">
        <div class="footer11">
            <div class="footer1">
                <h2>Наши контакты</h2>
                <div class="footer">
                    <i class="fa-solid fa-envelope"></i>
                    <div class="footer__text">+7 @yield('phone')</div>
                </div>
                <div class="footer">
                    <i class="fa-solid fa-mobile-screen-button"></i>
                    <div class="footer__text">@yield('email')</div>
                </div>
            </div>
            <div class="footer1">
                <div class="footer__map">
                    <i class="fa-solid fa-location-dot"></i>
                    <div class="footer__text">@yield('address')</div>
                </div>
                <div class="footer__map">
                    <div class="footer__text">
                        <div class="footer__soc">
                            <a href="@yield('telegram')" target="_blank"><i class="fa-brands fa-telegram"></i></a>
                        </div>
                        <div class="footer__soc">
                            <a href="@yield('whatsapp')" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
                        </div>
                        <div class="footer__soc">
                            <a href="@yield('instagram')" target="_blank"> <i class="fa-brands fa-instagram"></i></a>
                        </div>
                        <div class="footer__soc">
                            <a href="@yield('VK')" target="_blank"><i class="fa-brands fa-vk"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer1"></div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
<script src="{{ asset('scripts/vopros/js.js') }}"></script>
</body>
</html>
