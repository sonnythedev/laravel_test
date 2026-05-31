<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    //the following function returns storage path for the products json data
    private function getPath()
    {
        return storage_path('app/data/products.json');
    }

    //the following parses the product json data calculates total etc
    public function index()
    {
        $path = $this->getPath();
        if (!file_exists($path)) {
            if (!is_dir(dirname($path))) mkdir(dirname($path), 0777, true);
            file_put_contents($path, json_encode([]));
        }
        $products = json_decode(file_get_contents($path), true) ?? [];
        //this sorts the products array by created date
        usort($products, fn($a, $b) => strtotime($b['created_at']) - strtotime($a['created_at']));

        $grandTotal = 0;
        foreach ($products as &$p) {
            $p['total'] = (float)$p['quantity'] * (float)$p['price'];
            $grandTotal += $p['total'];
        }
        return view('products.index', compact('products', 'grandTotal'));
    }

    //the following modifies the products json by id
    //if there is no id match, it will just add the row
    public function store(Request $request)
    {
        $path = $this->getPath();
        $products = json_decode(file_get_contents($path), true) ?? [];

        if ($request->filled('id')) {
            foreach ($products as &$p) {
                if ($p['id'] == $request->id) {
                    $p['name'] = $request->name;
                    $p['quantity'] = (float)$request->quantity;
                    $p['price'] = (float)$request->price;
                    break;
                }
            }
        }
        else {
            $products[] = [
                'id' => time(),
                'name' => $request->name,
                'quantity' => (float)$request->quantity,
                'price' => (float)$request->price,
                'created_at' => now()->toDateTimeString(),
            ];
        }
        file_put_contents($path, json_encode(array_values($products)));
        return response()->json(['success' => true]);
    }

    //the following function deletes a row by id
    public function deleteProduct(Request $request)
    {
        $path = $this->getPath();
        $products = json_decode(file_get_contents($path), true) ?? [];

        //it Filters Out the array by id
        $products = array_filter($products, fn($p) => $p['id'] != $request->id);
        //Now save it
        file_put_contents($path, json_encode(array_values($products)));
        return response()->json(['success' => true]);
    }
}
