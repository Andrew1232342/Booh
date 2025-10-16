@extends('layout')

@section('css')
    {{ asset('css/main8.css') }}
@endsection

@section('title')
    Настраиваем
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

@section('menu')
    <div class="block__menu">
        <a href="{{ route('nastraivaem') }}"><div class="block__menu__item">Настраиваем</div></a>
        <a href="{{ route('vostonavlivaem') }}"><div class="block__menu__item">Восстанавливаем</div></a>
        <a href="{{ route('pomogaem') }}"><div class="block__menu__item">Помогаем</div></a>
        <a href="{{ route('efectivnost') }}"><div class="block__menu__item">Повышаем эффективность</div></a>
    </div>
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

@section('content')
    <div class="nastraivaem">
        <div class="nastraivaem__item">
            <img src="images/uslugi(dop)/6.png" alt="">
            <div class="nastraivaem__item__text">
                @foreach($podrobnieTitle as $element)
                    <div class="nastraivaem__item__text__suptitle grok1">{{ $element->text }}</div>
                @endforeach
            </div>
        </div>
        <div class="nastraivaem__item">
            <div class="nastraivaem__item__text">
                @foreach($podrobnieText as $element)
                    <div class="nastraivaem__item__text__suptitle grok1">{{ $element->text }}</div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
