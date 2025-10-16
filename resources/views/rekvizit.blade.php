@extends('layout')

@section('css')
    {{ asset('css/main3.css') }}
@endsection

@section('title')
    Реквезиты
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
    <a href="{{ route('home') }}">Главная</a> <i class="fa-solid fa-arrow-right"></i> <a href="#">Компании</a><i class="fa-solid fa-arrow-right"></i> Реквизиты
@endsection

@section('menu')
<div class="block__menu">
    <a href="{{ route('o_kompany') }}"><div class="block__menu__item">О компании</div></a>
    <a href="{{ route('rukovodstvo') }}"><div class="block__menu__item">Руководство</div></a>
    <a href="{{ route('partner') }}"><div class="block__menu__item">Партнеры</div></a>
    <a href="{{ route('rekvizit') }}"><div class="block__menu__item">Реквизиты</div></a>
    <a href="{{ route('vopros') }}"><div class="block__menu__item">Вопрос и ответ</div></a>
</div>
@endsection

@section('content')
    <p>Для запроса дополнительных документов, таких как свидетельства о госрегистрации и постановке на налоговый учет, пожалуйста, направьте обращение в бюро по электронной почте.</p>

    <div class="rekvezit">
        @foreach($rekvizits as $elemant)
            <div class="rekvezit__item">
                <div class="rekvezit__item__title">{{ $elemant->title }}</div>
                <div class="rekvezit__item__suptitle">{{ $elemant->suptitle }}</div>
            </div>
        @endforeach


{{--        <div class="rekvezit__item">--}}
{{--            <div class="rekvezit__item__title">Наименование:</div>--}}
{{--            <div class="rekvezit__item__suptitle">ИП Волкова Людмила Викторовна</div>--}}
{{--        </div>--}}
{{--        <div class="rekvezit__item">--}}
{{--            <div class="rekvezit__item__title">ИНН:</div>--}}
{{--            <div class="rekvezit__item__suptitle">622703588251</div>--}}
{{--        </div>--}}
{{--        <div class="rekvezit__item">--}}
{{--            <div class="rekvezit__item__title">ОГРНИП:</div>--}}
{{--            <div class="rekvezit__item__suptitle">310622930000035</div>--}}
{{--        </div>--}}
{{--        <div class="rekvezit__item">--}}
{{--            <div class="rekvezit__item__title">Юридический адрес:</div>--}}
{{--            <div class="rekvezit__item__suptitle">РОССИЯ, 390010, Рязань , Октябрьская, дом № 37, корпус 3, квартира 137</div>--}}
{{--        </div>--}}
{{--        <div class="rekvezit__item">--}}
{{--            <div class="rekvezit__item__title">Фактический адрес:</div>--}}
{{--            <div class="rekvezit__item__suptitle">Бизнес центр на улице Октябрьская 61</div>--}}
{{--        </div>--}}
{{--        <div class="rekvezit__item">--}}
{{--            <div class="rekvezit__item__title">Телефон, факс:</div>--}}
{{--            <div class="rekvezit__item__suptitle">+7 (905) 691 27 46</div>--}}
{{--        </div>--}}
{{--        <div class="rekvezit__item">--}}
{{--            <div class="rekvezit__item__title">Расчетный счет:</div>--}}
{{--            <div class="rekvezit__item__suptitle">40802810353000021888</div>--}}
{{--        </div>--}}
{{--        <div class="rekvezit__item">--}}
{{--            <div class="rekvezit__item__title">Банк:</div>--}}
{{--            <div class="rekvezit__item__suptitle">РЯЗАНСКОЕ ОТДЕЛЕНИЕ N 8606 ПАО СБЕРБАНК</div>--}}
{{--        </div>--}}
{{--        <div class="rekvezit__item">--}}
{{--            <div class="rekvezit__item__title">Корр. счет:</div>--}}
{{--            <div class="rekvezit__item__suptitle">30101810500000000614</div>--}}
{{--        </div>--}}
{{--        <div class="rekvezit__item">--}}
{{--            <div class="rekvezit__item__title">Свидетельство:</div>--}}
{{--            <div class="rekvezit__item__suptitle">62 №02123155 от 12.11.2015</div>--}}
{{--        </div>--}}
    </div>
@endsection
