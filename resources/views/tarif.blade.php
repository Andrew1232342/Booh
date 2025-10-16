@extends('layout')

@section('css')
    {{ asset('css/main6.css') }}
@endsection

@section('title')
    Тарифы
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
    <a href="{{ route('home') }}">Главная</a> <i class="fa-solid fa-arrow-right"></i> Тарифы
@endsection

@section('content')
    <div class="tarif">
        @foreach($tarifs as $tarif)
            <div class="tarif__item">
                <img src="images/tarif/{{ $tarif->file_name }}" alt="">
                <div class="tarif__item__text">
                    <div class="tarif__item__text__title">{{ $tarif->title }}</div>
                    <div class="tarif__item__text__nalichea">
                        <div class="tarif__item__text__nalichea__block">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div class="tarif__item__text__nalichea__text">В наличии</div>
                    </div>
                </div>
                <div class="tarif__item__price">
                    <div class="tarif__item__price__number">От {{ $tarif->price }} р.</div>
                    <div class="tarif__item__price__button" data-bs-toggle="modal" data-bs-target="#modal{{ $tarif->id }}">Заказать</div>
                </div>
            </div>

            <div class="modal fade" id="modal{{ $tarif->id }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">{{ $tarif->title }}</h1>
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
                                        <input type="text" class="form-control" id="floatingPassword" placeholder="Password" disabled value="{{ $tarif->title }}">
                                        <label for="floatingPassword">Продукт:</label>
                                        <input type="hidden" value="{{ $tarif->title }}" name="product">
                                    </div>
                                </div>
                                <div class="form-floating mb-3">
                                    <textarea class="form-control form__textaria" name="message" placeholder="Leave a comment here" id="floatingTextarea"></textarea>
                                    <label for="floatingTextarea">Сообщение:</label>
                                </div>
                                <div class="form-check mb-3 form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox1{{ $tarif->id }}" value="option1">
                                    <label class="form-check-label" for="inlineCheckbox1"><a href="{{ route('rersonalnue__danae') }}">Я согласен на обработку персональных данных</a></label>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                                    <button type="submit" id="button{{ $tarif->id }}" disabled class="btn btn-primary">Отправить</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <script src="{{ asset('scripts/tarif/js.js') }}"></script>
@endsection
