@extends('layout')

@section('css')
    {{ asset('css/main9.css') }}
@endsection

@section('title')
    Контакты
@endsection

@section('telegram')
    @foreach($social as $element)
        {{ $element->telegram }}
    @endforeach
@endsection
@section('instagram')
    @foreach($social as $element)
        {{ $element->instagram }}
    @endforeach
@endsection
@section('VK')
    @foreach($social as $element)
        {{ $element->VK }}
    @endforeach
@endsection
@section('whatsapp')
    @foreach($social as $element)
        {{ $element->whatsapp }}
    @endforeach
@endsection

@section('phone')
    @foreach($contacts as $element)
        {{ $element->phone }}
    @endforeach
@endsection
@section('address')
    @foreach($contacts as $element)
        {{ $element->address }}
    @endforeach
@endsection
@section('email')
    @foreach($contacts as $element)
        {{ $element->email }}
    @endforeach
@endsection

@section('path')
    <a href="{{ route('home') }}">Главная</a> <i class="fa-solid fa-arrow-right"></i> Контакты
@endsection

@section('menu')
    <div class="block__menu">
        <div class="block__item">
                <div class="block__item-img">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <div class="block__item-text">
                    <div class="block__item-text-1">Адрес</div>
                    @foreach($contacts as $element)
                        <div class="block__item-text-2">{{ $element->address }}</div>
                    @endforeach
                </div>
            </div>
        <div class="block__item">
                <div class="block__item-img">
                    <i class="fa-solid fa-phone"></i>
                </div>
                <div class="block__item-text">
                    <div class="block__item-text-1">Телефон</div>
                    @foreach($contacts as $element)
                        <div class="block__item-text-2">+7 {{ $element->phone }}</div>
                    @endforeach
                </div>
            </div>
        <div class="block__item">
                <div class="block__item-img">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <div class="block__item-text">
                    <div class="block__item-text-1">E-mail</div>
                    @foreach($contacts as $element)
                        <div class="block__item-text-2">{{ $element->email }}</div>
                    @endforeach
                </div>
            </div>
        <div class="block__item">
                <div class="block__item-img">
                    <i class="fa-regular fa-clock"></i>
                </div>
                <div class="block__item-text">
                    <div class="block__item-text-1">Часы работы</div>
                    @foreach($contacts as $element)
                        <div class="block__item-text-2">{{ $element->clock }}</div>
                    @endforeach
                </div>
            </div>
    </div>

    <h6>Социальная информация</h6>

    <div class="block__menu grok">
        <a href="@foreach($social as $element)
            {{ $element->telegram }}
        @endforeach
        " target="_blank"><div class="block__item">
            <div class="block__item-img">
                <i class="fa-brands fa-telegram"></i>
            </div>
            <div class="block__item-text">
                <div class="block__item-text-1">Telegram</div>
            </div>
        </div></a>
        <a href="@foreach($social as $element)
            {{ $element->whatsapp }}
        @endforeach
        " target="_blank"><div class="block__item">
            <div class="block__item-img">
                <i class="fa-brands fa-whatsapp"></i>
            </div>
            <div class="block__item-text">
                <div class="block__item-text-1">Whatsapp</div>
            </div>
        </div></a>
        <a href="@foreach($social as $element)
            {{ $element->instagram }}
        @endforeach
        " target="_blank"><div class="block__item">
            <div class="block__item-img">
                <i class="fa-brands fa-instagram"></i>
            </div>
            <div class="block__item-text">
                <div class="block__item-text-1">Instagram</div>
            </div>
        </div></a>
        <a href="@foreach($social as $element)
            {{ $element->VK }}
        @endforeach
        " target="_blank"><div class="block__item">
            <div class="block__item-img">
                <i class="fa-brands fa-vk"></i>
            </div>
            <div class="block__item-text">
                <div class="block__item-text-1">VK</div>
            </div>
        </div></a>
    </div>
@endsection

@section('content')
    <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3Afa5ad365481d203a21ddec85782308ec2d90f169c42098e258655b3e50a69303&amp;source=constructor" width="1052" height="384" frameborder="0"></iframe>

    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2308.383019702898!2d39.66000097733675!3d54.65008177269602!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4149e2e7e6e8af79%3A0x7f8137ded9d3c639!2z0JHQmNCX0J3QldChLdCm0JXQndCi0KA!5e0!3m2!1sru!2sru!4v1759148143397!5m2!1sru!2sru" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

    <div class="form">
        <form action="/review/check" method="post">
            @csrf
            <div class="form-floating">
                <input type="text" name="name" class="form-control" id="floatingInput" placeholder="name@example.com">
                <label for="floatingInput">Имя: </label>
            </div>
            <div class="form-floating">
                <input type="email" name="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                <label for="floatingInput">E-mail: </label>
            </div>
            <div class="form-floating">
                <input type="tel" name="phone" class="form-control" id="floatingPassword" placeholder="Password">
                <label for="floatingPassword">Телефон</label>
            </div>
            <div class="form-floating">
                <textarea class="form-control" name="message" placeholder="Leave a comment here" id="floatingTextarea2" style="height: 100px"></textarea>
                <label for="floatingTextarea2">Что вас интересует</label>
            </div>
            <button type="submit" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal3">
                Заказать
            </button>
        </form>
    </div>
@endsection
