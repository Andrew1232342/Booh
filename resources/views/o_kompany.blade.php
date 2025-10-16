@extends('layout')

@section('css')
    {{ asset('css/main1.css') }}
@endsection

@section('title')
    О компании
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
    <a href="{{ route('home') }}">Главная</a> <i class="fa-solid fa-arrow-right"></i> Компании <i class="fa-solid fa-arrow-right"></i> О компании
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
    @foreach($company as $element)
        <div class="content__title">
            <img src="images/O%20kompany/1.png" alt="">
            {!! $element->description !!}
        </div>
    @endforeach
@endsection
