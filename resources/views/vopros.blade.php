@extends('layout')

@section('css')
    {{ asset('css/main4.css') }}
@endsection

@section('title')
    Вопросы и ответы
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
    <a href="{{ route('home') }}">Главная</a> <i class="fa-solid fa-arrow-right"></i> Компании<i class="fa-solid fa-arrow-right"></i> Вопрос и ответ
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
    <p>В данном разделе приведены ответы на часто задаваемые вопросы.</p>

    <div class="vopros">
        <div class="vopros__item">Общие вопросы</div>
        <div class="vopros__item">Вопросы по услугам</div>
        <div class="vopros__item">Ценообразование</div>
        <div class="vopros__item">Налоговая оптимизация</div>
    </div>

    <div class="vopros__item__block1">
        <div class="accordion accordion-flush" id="accordionFlushExample">
            @foreach($reviews as $element)
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse{{ $element->accordion__flush }}" aria-expanded="false" aria-controls="flush-collapse{{ $element->accordion__flush }}">
                            {{ $element->accordion__name }}
                        </button>
                    </h2>
                    <div id="flush-collapse{{ $element->accordion__flush }}" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                        <div class="accordion-body">{{ $element->accordion__body }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="vopros__item__block2">
        <div class="accordion accordion-flush" id="accordionFlushExample1">
            @foreach($reviews2 as $element)
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse{{ $element->accordion__flush }}" aria-expanded="false" aria-controls="flush-collapse{{ $element->accordion__flush }}">
                            {{ $element->accordion__name }}
                        </button>
                    </h2>
                    <div id="flush-collapse{{ $element->accordion__flush }}" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                        <div class="accordion-body">{{ $element->accordion__body }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="vopros__item__block3">
        <div class="accordion accordion-flush" id="accordionFlushExample">
            @foreach($reviews3 as $element)
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse{{ $element->accordion__flush }}" aria-expanded="false" aria-controls="flush-collapse{{ $element->accordion__flush }}">
                            {{ $element->accordion__name }}
                        </button>
                    </h2>
                    <div id="flush-collapse{{ $element->accordion__flush }}" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                        <div class="accordion-body">
                            {{ $element->accordion__body }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="vopros__item__block4">
        <div class="accordion accordion-flush" id="accordionFlushExample">
            @foreach($reviews4 as $element)
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse{{ $element->accordion__flush }}" aria-expanded="false" aria-controls="flush-collapse{{ $element->accordion__flush }}">
                            {{ $element->accordion__name }}
                        </button>
                    </h2>
                    <div id="flush-collapse{{ $element->accordion__flush }}" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                        <div class="accordion-body">{{ $element->accordion__body }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
