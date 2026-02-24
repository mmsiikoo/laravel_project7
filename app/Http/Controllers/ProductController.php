<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // метод для списку товарів (GET)
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // метод для одного товару з параметром (GET з параметром)
    public function show(int $id)
    {
        $products = Product::all();

        //-1, тому що масиви починаються з 0 (id 1 = індекс 0, id 2 = індекс 1)
        $index = $id - 1;

        // перевірка, чи існує такий товар у масиві
        if (isset($products[$index])) {
            $product = $products[$index];
        } else {
            $product = null; //якщо ввести число більше 3
        }

        return view('products.show', compact('product', 'id'));
    }

    //метод для імітації POST запиту
    public function store(Request $request)
    {
        //беру дані з POST
        $name = $request->post('name');

        //перевірка
        if (!$name) {
            return "Помилка: Ім'я не передано!";
        }

        //повернення успішного результату ( через склеювання рядків (конкатенацію) )
        return "Товар '" . $name . "' успішно додано!";

    }
}
