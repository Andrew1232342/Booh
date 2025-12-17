<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kaushan+Script&family=Kumbh+Sans:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="icon" type="image/png" sizes="192x192" href="images/IMAGE 2025-09-18 11_15_56 2.png">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <title>БухСервис</title>
</head>
<body>
<div class="headerr">
    <div class="container">
        <div class="header">
            <div class="header1">
                <i class="fa-solid fa-phone"></i>
                @foreach($contacts as $element)
                    <div class="header1__phone">+7 {{ $element->phone }} </div>
                @endforeach
                <button type="button" class="btn header1__phone" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                    Заказать звонок
                </button>
            </div>
            <div class="header2">
                <i class="fa-solid fa-location-dot"></i>
                @foreach($contacts as $element)
                    <div class="header2__text">{{ $element->address }}</div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="header__fixed">
    <div class="container">
        <header>
            <div class="header__title">
                <img src="images/header/logo.png" alt="">
                <div class="header__name">БухСервис</div>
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
                            <!--                            <ul class="dropdown-menu">-->
                            <!--                                <li><a class="dropdown-item" href="#">Комплексное обслуживание</a></li>-->
                            <!--                                <li><a class="dropdown-item" href="#">Индивидуальные решения</a></li>-->
                            <!--                            </ul>-->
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
            <div class="header__name">БухСервис</div>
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
                        <!--                            <ul class="dropdown-menu">-->
                        <!--                                <li><a class="dropdown-item" href="#">Комплексное обслуживание</a></li>-->
                        <!--                                <li><a class="dropdown-item" href="#">Индивидуальные решения</a></li>-->
                        <!--                            </ul>-->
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

<div id="carouselExampleRide" class="carousel slide" data-bs-ride="true">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <div class="slider__title">Бухгалтерские услуги</div>
            <div class="slider__text">Ведем полный бухгалтерский и налоговый учет, своевременно сдаем всю отчетность. Начисляем заработную плату, отпускные и больничные, берем на себя кадровое делопроизводство. Оградим вас от проверок и общения с налоговой, ПФР и ФСС. Обеспечим защиту ваших интересов в спорах с госорганами.</div>
            <img src="images/slider/IMAGE%202025-09-18%2011_23_53%201.png" class="d-block w-100" alt="...">
        </div>
        <div class="carousel-item">
            <img src="images/slider/2.png" class="d-block w-100" alt="...">
        </div>
        <div class="carousel-item">
            <img src="images/slider/3.png" class="d-block w-100" alt="...">
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleRide" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleRide" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<section class="PHOTO">
    <div class="container">
        <div class="photo row">
            <div class="photo__item col-lg-3">
                <img src="../images/photo/1.png" alt="">
                <div class="photo__item__text">Регистрация бизнеса</div>

                <img src="../images/photo/4.png" alt="">
                <div class="photo__item__text">Введение восстановление бухгалтерского учёта</div>
            </div>
            <div class="photo__item col-lg-6">
                <img src="../images/photo/2.png" alt="">
                <div class="photo__item__text text1">Передача вашей бухгалтерии на обслуживание в БУХСЕРВИС — это современный и эффективный подход к управлению финансами компании. Это не просто «учет за зарплату», а комплексное партнерство, которое освобождает вас от рутины, минимизирует риски и позволяет сфокусироваться на развитии бизнеса.</div>
            </div>
            <div class="photo__item col-lg-3">
                <img src="../images/photo/3.png" alt="">
                <div class="photo__item__text">Консультация по вопросам налогообложения</div>

                <img src="../images/photo/5.png" alt="">
                <div class="photo__item__text">Юридическая поддержка бизнеса</div>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <section class="USLUGI">
        <h1 data-aos="flip-down">Услуги</h1>
        <div class="uslugi">
            <div data-aos="fade-down-right" class="uslugi__item">
                <div class="uslugi__wrap">
                    <img src="images/uslugi/3.png" alt="">
                    <div class="uslugi__text">
                        <div class="uslugi__title">Регистрация бизнеса</div>
                        <p>Откроем ИП или ООО в течении часа, без уплаты госпошлин и посещений нотариуса.</p>
                    </div>
                </div>
            </div>
            <div data-aos="fade-down-left" class="uslugi__item">
                <div class="uslugi__wrap">
                    <img src="../images/uslugi/2.png" alt="">
                    <div class="uslugi__text">
                        <div class="uslugi__title">Восстановление бухгалтерского учета</div>
                        <p>Если бывшая бухгалтерия не отдаёт базу 1С, или учёт вообще не вёлся, всегда есть возможность его восстановить. Для нас нет нерешимых задач.</p>
                    </div>
                </div>
            </div>
            <div data-aos="fade-up-right" class="uslugi__item">
                <div class="uslugi__wrap">
                    <img src="images/uslugi/1.png" alt="">
                    <div class="uslugi__text">
                        <div class="uslugi__title">Введение бухгалтерского и налогового учета</div>
                        <p>Ваша бухгалтерия в надёжных руках. Оказываем полный комплекс услуг, от ввода первичной документации до подготовки и сдачи отчётности.</p>
                    </div>
                </div>
            </div>
            <div data-aos="fade-up-left" class="uslugi__item">
                <div class="uslugi__wrap">
                    <img src="images/uslugi/4.png" alt="">
                    <div class="uslugi__text">
                        <div class="uslugi__title">Ликвидация ИП</div>
                        <p>При закрытии ИП необходимо учесть все нюансы.</p>
                        <p>От закрытия кассы до подготовки декларации.</p>
                        <p>Мы предоставляем комплексную услугу по ликвидации ИП.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<section class="PRODUCT">
    <h1 data-aos="zoom-in">Наши продукты</h1>
    <div class="product">
        <div data-aos="zoom-out-right" class="product__item">
            <img src="images/product/1.png" alt="">
            <div class="product__item__title">Тариф для ИП</div>
            <div class="product__item__price">От 5000 руб</div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal1">
                Заказать
            </button>
        </div>
        <div data-aos="zoom-out-up" class="product__item">
            <img src="images/product/2.png" alt="">
            <div class="product__item__title">Тариф для ООО НА УСН</div>
            <div class="product__item__price">От 10000 руб</div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal2">
                Заказать
            </button>
        </div>
        <div data-aos="zoom-out-left" class="product__item">
            <img src="images/product/3.png" alt="">
            <div class="product__item__title">Тариф для ООО НО ОСНО</div>
            <div class="product__item__price">От 15000 руб</div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal3">
                Заказать
            </button>
        </div>
    </div>

    <div class="modal fade" id="modal1" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Тариф для ИП</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/review/check1" method="post">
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
                            <div class="form-floating mb-3 form__inputs">
                                <input type="email" name="email" class="form-control" id="floatingPassword" placeholder="Password">
                                <label for="floatingPassword">Ваш e-mail:</label>
                            </div>
                            <div class="form-floating mb-3 form__inputs">
                                <input type="text"class="form-control" id="floatingPassword" placeholder="Password" value="Тариф по ИП" disabled>
                                <label for="floatingPassword">Продукт:</label>
                                <input type="hidden" name="product" value="Тариф по ИП">
                            </div>
                        </div>
                        <div class="form-floating mb-3">
                            <textarea class="form-control form__textaria" name="message" placeholder="Leave a comment here" id="floatingTextarea"></textarea>
                            <label for="floatingTextarea">Сообщение:</label>
                        </div>
                        <div class="form-check mb-3 form-check-inline">
                            <input class="form-check-input grok7" type="checkbox" id="inlineCheckbox12" value="option1">
                            <label class="form-check-label" for="inlineCheckbox1"><a href="{{ route('rersonalnue__danae') }}">Я согласен на обработку персональных данных</a></label>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                            <button type="submit" id="button2" disabled class="btn btn-primary">Отправить</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Тариф для ООО НА УСН</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/review/check1" method="post">
                        @csrf
                        <div class="form__input">
                            <div class="form-floating mb-3 form__inputs" >
                                <input type="text"  name="name" class="form-control" id="floatingInput" placeholder="name@example.com">
                                <label for="floatingInput">Имя: </label>
                            </div>
                            <div class="form-floating mb-3 form__inputs">
                                <input type="tel" name="phone" class="form-control" id="floatingPassword" placeholder="Password">
                                <label for="floatingPassword">Ваш телефон:</label>
                            </div>
                            <div class="form-floating mb-3 form__inputs">
                                <input type="email" name="email" class="form-control" id="floatingPassword" placeholder="Password">
                                <label for="floatingPassword">Ваш e-mail:</label>
                            </div>
                            <div class="form-floating mb-3 form__inputs">
                                <input type="text" class="form-control" id="floatingPassword" placeholder="Password" disabled value="Тариф для ООО НА УСН">
                                <label for="floatingPassword">Продукт:</label>
                                <input type="hidden" name="product" value="Тариф для ООО НА УСН">
                            </div>
                        </div>
                        <div class="form-floating mb-3">
                            <textarea class="form-control form__textaria" name="message" placeholder="Leave a comment here" id="floatingTextarea"></textarea>
                            <label for="floatingTextarea">Сообщение:</label>
                        </div>
                        <div class="form-check mb-3 form-check-inline">
                            <input class="form-check-input grok7" type="checkbox" id="inlineCheckbox13" value="option1">
                            <label class="form-check-label" for="inlineCheckbox1"><a href="{{ route('rersonalnue__danae') }}">Я согласен на обработку персональных данных</a></label>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                            <button type="submit" id="button3" disabled class="btn btn-primary">Отправить</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal3" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Тариф для ООО НО ОСНО</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/review/check1" method="post">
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
                            <div class="form-floating mb-3 form__inputs">
                                <input type="email" name="email" class="form-control" id="floatingPassword" placeholder="Password">
                                <label for="floatingPassword">Ваш e-mail:</label>
                            </div>
                            <div class="form-floating mb-3 form__inputs">
                                <input type="text" class="form-control" id="floatingPassword" placeholder="Password" disabled value="Тариф для ООО НО ОСНО">
                                <label for="floatingPassword">Продукт:</label>
                                <input type="hidden" name="product" value="Тариф для ООО НО ОСНО">
                            </div>
                        </div>
                        <div class="form-floating mb-3">
                            <textarea class="form-control form__textaria" name="message" placeholder="Leave a comment here" id="floatingTextarea"></textarea>
                            <label for="floatingTextarea">Сообщение:</label>
                        </div>
                        <div class="form-check mb-3 form-check-inline">
                            <input class="form-check-input grok7" type="checkbox" id="inlineCheckbox14" value="option1">
                            <label class="form-check-label" for="inlineCheckbox1"><a href="{{ route('rersonalnue__danae') }}">Я согласен на обработку персональных данных</a></label>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                            <button type="submit" disabled id="button4" class="btn btn-primary">Отправить</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="PARTNER">
    <h1>Наши партнеры</h1>
    <div class="container">
        <div class="partner__photo">
            <img src="images/partner/Alfa-Bank.svg%201.png" alt="">
            <img src="images/partner/images%201.png" alt="">
            <img src="images/partner/vtb_large%201.png" alt="">
            <img src="images/partner/zagruzhennoe-1%201.png" alt="">
        </div>
    </div>
</section>

<section class="FORM">
    <div class="container">
        <h1 data-aos="fade-up" data-aos-anchor-placement="top-bottom">Нужна консультация</h1>
        <div class="form">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/review/check" method="post" class="form11">
                @csrf
                <div class="form__input">
                    <div data-aos="fade-down-right" class="form-floating mb-3 form__inputs" >
                        <input type="text" name="name" class="form-control input1Form1" id="floatingInput" placeholder="name@example.com">
                        <label for="floatingInput">Имя: </label>
                    </div>
                    <div data-aos="zoom-in-down" class="form-floating mb-3 form__inputs">
                        <input type="tel" name="phone" inputmode="tel" autocomplete="tel" pattern="[\+]\d{1,3}\d{10}" class="form-control input2Form1" id="floatingPassword" placeholder="Password">
                        <label for="floatingPassword">Ваш телефон:</label>
                    </div>
                    <div data-aos="fade-down-left" class="form-floating form__inputs">
                        <input type="email" name="email" class="form-control input3Form1" id="floatingPassword" placeholder="Password">
                        <label for="floatingPassword">Ваш e-mail:</label>
                    </div>
                </div>
                <div data-aos="fade-up" class="form-floating">
                    <textarea class="form-control form__textaria" name="message" placeholder="Leave a comment here" id="floatingTextarea"></textarea>
                    <label for="floatingTextarea">Что вас интересует:</label>
                </div>
                <div data-aos="fade-right" class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" id="inlineCheckbox11" value="option1">
                    <label class="form-check-label" for="inlineCheckbox1"><a href="{{ route('rersonalnue__danae') }}" class="grok6">Я согласен на обработку персональных данных</a></label>
                </div>
                <button id="button1" data-aos="flip-down" disabled class="form__button" type="submit">Задать вопрос</button>
            </form>
        </div>
    </div>
</section>

<section class="KOMPANY">
    <div class="container">
        <h1 data-aos="flip-up">О компании</h1>
        <div data-aos="fade-right" class="kompany__text">
            Ведем полный бухгалтерский и налоговый учет, сопровождаем сделки, оптимизируем финансовые потоки. Решаем вопросы кадрового делопроизводства, расчетов с персоналом и легализации иностранных сотрудников. Возьмем на себя все взаимодействие с налоговой, фондами и другими госорганами, оградим от проверок и защитим ваши интересы.
        </div>
        <div data-aos="fade-left" class="kompany__text">
            Выявим скрытые резервы для снижения издержек, предложим законные способы налоговой экономии, вернем ваше время для решения стратегических задач. Подберем оптимальную схему работы: от разового аудита до полного аутсорсинга, с учетом специфики вашего бизнеса и планируемого бюджета. Начните с консультации или отдельной услуги, постепенно подключая остальной функционал, или сразу передайте нам все рутинные операции.
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <div class="footer11">
            <div class="footer1">
                <h2>Наши контакты</h2>
                <div class="footer">
                    <i class="fa-solid fa-envelope"></i>
                    @foreach($contacts as $element)
                        <div class="footer__text">+7 {{ $element->phone }}</div>
                    @endforeach
                </div>
                <div class="footer">
                    <i class="fa-solid fa-mobile-screen-button"></i>
                    @foreach($contacts as $element)
                        <div class="footer__text">{{ $element->email }}</div>
                    @endforeach
                </div>
            </div>
            <div class="footer1">
                <div class="footer__map">
                    <i class="fa-solid fa-location-dot"></i>
                    @foreach($contacts as $element)
                        <div class="footer__text">{{ $element->address }}</div>
                    @endforeach
                </div>
                <div class="footer__map">
                    <div class="footer__text">
                        <div class="footer__soc">
                            <a href="
                            @foreach($social as $element)
                                {{ $element->telegram }}
                            @endforeach
                            " target="_blank"><i class="fa-brands fa-telegram"></i></a>
                        </div>
                        <div class="footer__soc">
                            <a href="
                            @foreach($social as $element)
                                {{ $element->whatsapp }}
                            @endforeach
                            " target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
                        </div>
                        <div class="footer__soc">
                            <a href="
                            @foreach($social as $element)
                                {{ $element->instagram }}
                            @endforeach
                            " target="_blank"> <i class="fa-brands fa-instagram"></i></a>
                        </div>
                        <div class="footer__soc">
                            <a href="
                            @foreach($social as $element)
                                {{ $element->VK }}
                            @endforeach
                            " target="_blank"><i class="fa-brands fa-vk"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="{{ asset('scripts/index/js.js') }}"></script>
<script src="{{ asset('scripts/index/script.js') }}"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
<script src="{{ asset('scripts/index/app.js') }}"></script>
</div>
</html>
