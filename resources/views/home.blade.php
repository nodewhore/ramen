@extends('layouts.app')

@section('title', 'Ванми Рамэн')
@section('bodyClass', 'page-home')

@section('content')
<main class="home-page">
  <div class="center-buttons">
    <h1 class="home-title">Ванми Рамэн</h1>

    <a href="{{ route('menu') }}" class="menu-btn">Меню</a>

    <a
      href="https://netmonet.co/qr/934448/tip?o=13"
      class="menu-btn"
      target="_blank"
      rel="noopener noreferrer"
    >
      Чаевые
    </a>

    <a
      href="https://yandex.com/maps/org/ramen/231208955340/reviews/?ll=30.273567%2C59.941290&tab=reviews&z=16.78"
      class="menu-btn"
      target="_blank"
      rel="noopener noreferrer"
    >
      Отзывы
    </a>
  </div>
</main>
@endsection

