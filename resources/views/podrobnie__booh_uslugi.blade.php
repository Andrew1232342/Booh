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

@section('menu')
    <div class="block__menu">
        <a href="{{ route('nastraivaem') }}"><div class="block__menu__item">Настраиваем</div></a>
        <a href="{{ route('vostonavlivaem') }}"><div class="block__menu__item">Восстанавливаем</div></a>
        <a href="{{ route('pomogaem') }}"><div class="block__menu__item">Помогаем</div></a>
        <a href="{{ route('efectivnost') }}"><div class="block__menu__item">Повышаем эффективность</div></a>
    </div>
@endsection

@section('content')
    <div class="nastraivaem grok2">
        <div class="nastraivaem__item">
            <img src="images/uslugi(dop)/1.png" alt="">
            <div class="nastraivaem__item__text">
{{--                <div class="nastraivaem__item__text__suptitle grok1">Полное ведение бухгалтерского и налогового учета в строгом соответствии с законодательством РФ</div>--}}
{{--                <div class="nastraivaem__item__text__suptitle grok1">Бесперебойная работа и безопасное резервное копирование вашей базы 1С на защищенных серверах</div>--}}
{{--                <div class="nastraivaem__item__text__suptitle grok1">Оптимизация налоговой нагрузки и разработка индивидуальной налоговой стратегии</div>--}}
{{--                <div class="nastraivaem__item__text__suptitle grok1">Минимизация рисков и защита от финансовых потерь</div>--}}

                @foreach($podrobnieTitle as $element)
                    <div class="nastraivaem__item__text__suptitle grok1">{{ $element->text }}</div>
                @endforeach
            </div>
        </div>
        <div class="nastraivaem__item">
            @foreach($podrobnieText as $element)
                <p>{{ $element->text }}</p>
            @endforeach
        </div>
    </div>
@endsection
