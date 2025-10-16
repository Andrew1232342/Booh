@extends('layout')

@section('css')
    {{ asset('css/main8.css') }}
@endsection

@section('title')
    Восстонавливаем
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
@section('email')
    @foreach($contacts as $element)
        {{ $element->email }}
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

@section('path')
    <a href="{{ route('home') }}">Главная</a> <i class="fa-solid fa-arrow-right"></i> <a href="#">Услуги</a><i class="fa-solid fa-arrow-right"></i> Восстанавливаем
@endsection

@section('menu')
    <div class="block__menu">
        <a href="{{ route('nastraivaem') }}"><div class="block__menu__item">Настраиваем</div></a>
        <a href="{{ route('vostonavlivaem') }}"><div class="block__menu__item">Восстанавливаем</div></a>
        <a href="{{ route('pomogaem') }}"><div class="block__menu__item">Помогаем</div></a>
        <a href="{{ route('efectivnost') }}"><div class="block__menu__item">Повышаем эффективность</div></a>
    </div>
@endsection

@section('content')
    <div class="nastraivaem">
        @foreach($vostonavlivaem as $element)
            <div class="nastraivaem__item">
                <img src="images/vostonavlivaem/{{ $element->img__name }}" alt="">
                <div class="nastraivaem__item__text">
                    <div class="nastraivaem__item__text__title">{{ $element->title }}</div>
                    @foreach($element->text as $el)
                        <div class="nastraivaem__item__text__suptitle">{{ $el->text }}</div>
                    @endforeach
                    @if($element->id == 1)
                        <a href="{{ route('podrobnie__vostonavlivaem') }}"><div class="nastraivaem__item__text__button">Подробнее <div>></div></div></a>
                    @endif
                    @if($element->id == 2)
                        <a href="{{ route('podrobnie__consultacia') }}"><div class="nastraivaem__item__text__button">Подробнее <div>></div></div></a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endsection
