@extends('layouts.main') {{-- наслідування базового шаблону (завдання 2.4) --}}

@section('content')
    <h2>Деталі товару №{{ $id }}</h2> {{-- виведення параметру з url (завдання 1.2) --}}

    {{-- перевірка if (завдання 2.3) --}}
    @if(isset($product))
        <div style="border: 1px solid #ccc; padding: 15px; border-radius: 5px;">
            {{-- вставка змінних об'єкта (завдання 2.1) --}}
            <h3>Назва: {{ $product->name }}</h3>
            <p>Ціна: <strong>{{ $product->price }} грн</strong></p>
        </div>
    @else
        <p>Товар не знайдено.</p>
    @endif

    <br>
    <a href="/">Повернутися до списку</a>
@endsection
