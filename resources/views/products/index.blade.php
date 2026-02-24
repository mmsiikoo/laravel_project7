@extends('layouts.main') {{-- наслідування від базового шаблону (завдання 2.4) --}}

@section('content')
    <h2>Список доступних товарів:</h2>

    {{-- if (завдання 2.3) --}}
    @if(isset($products) && count($products) > 0)
        <ul>
            {{-- foreach (завдання 2.2) --}}
            @foreach($products as $product)
                <li>
                    {{-- динамічне посилання за id товару --}}
                    <a href="/products/{{ $product->id }}">
                        <strong>{{ $product->name }}</strong>
                    </a>
                    — {{ $product->price }} грн
                </li>
            @endforeach
        </ul>
    @else
        <p>На жаль, товарів поки немає.</p>
    @endif

    <hr>
    <h3>Додати товар (Демонстрація POST):</h3>
    <form action="/" method="POST">
        @csrf {{-- Обов'язковий токен захисту Laravel --}}
        <input type="text" name="name" placeholder="Назва товару">
        <button type="submit">Додати</button>
    </form>
@endsection
