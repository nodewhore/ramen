@extends('layouts.app')

@section('title', $dish->name . ' — Ванми Рамэн')
@section('bodyClass', 'page-dish')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/dish.css') }}">
@endpush

@section('content')
<main class="dish-page">
  <div class="container py-4">

    @php
      $img = $dish->image
        ? (\Illuminate\Support\Str::startsWith($dish->image, ['http://', 'https://', '/'])
            ? $dish->image
            : asset($dish->image))
        : asset('assets/image/menu/placeholder.png');

      $hasSmall = !is_null($dish->price_small);
      $hasBig   = !is_null($dish->price_big);
    @endphp

    <article class="dish-card dish-layout">

      <div class="dish-left">
        <img src="{{ $img }}" alt="{{ $dish->name }}" class="dish-image" />
      </div>

      <div class="dish-right">
        <h1 class="dish-title">{{ $dish->name }}</h1>

        @if($dish->name_cn)
          <div class="dish-cn">{{ $dish->name_cn }}</div>
        @endif

        @if($dish->description)
          <p class="dish-description">{{ $dish->description }}</p>
        @endif

        <div class="dish-prices">
          @if($hasSmall)
            <div class="dish-price">
              {{ $dish->size_small ? $dish->size_small . ' — ' : '' }}{{ $dish->price_small }} &#8381;
            </div>
          @endif

          @if($hasBig)
            <div class="dish-price">
              {{ $dish->size_big ? $dish->size_big . ' — ' : '' }}{{ $dish->price_big }} &#8381;
            </div>
          @endif

          @if(!$hasSmall && !$hasBig)
            <div class="dish-price">Цена уточняется</div>
          @endif
        </div>

        {{-- опционально: ссылка назад в меню --}}
        <a href="{{ route('menu') }}" class="dish-back-link">
          ← Назад в меню
        </a>
      </div>

    </article>
  </div>
</main>
@endsection