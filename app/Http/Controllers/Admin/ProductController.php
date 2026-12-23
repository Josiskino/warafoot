<?php

namespace App\Http\Controllers\Admin;

use App\Product;
use App\ProductType;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('check.admin');
    }
    public function index()
    {
        $product_types = ProductType::all();
        $products = Product::all();
        $page = 'products';
        return view('admin.store.products', compact('product_types', 'products', 'page'));
    }

    public function create()
    {
        $product_types = ProductType::all();
        $page = 'products';
        return view('admin.store.create_product', compact('product_types', 'page'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_type' => 'required|exists:product_types,id',
            'name_product' => 'required',
            'price_product' => 'required',
            'image_product' => 'required|file|image'
        ], [
            'product_type.required' => 'Veuillez sélectionner un type de produits',
            'product_type.exists' => 'Ce type de produit n\'existe pas',
            'name_product.required' => 'Veuillez renseigner le nom du produit',
            'price_product.required' => 'Veuillez renseigner le prix du produit',
            'image_product.required' => 'Veuillez renseigner l\'image du produit',
            'image_product.file' => 'Veuillez sélectionner un fichier',
            'image_product.image' => 'Erreur! Veuillez choisir une image'
        ]);

        Product::create([
            'product_type_id' => $request->get('product_type'),
            'name' => $request->get('name_product'),
            'price' => $request->get('price_product'),
            'image' => request('image_product')->store('boutique/type'.$request->get('product_type'), 'public')
        ]);

        return redirect()->route('admin.store')->with('success', 'Le produit a été ajouté avec succès');
    }

    public function show(Product $product)
    {
        $product_types = ProductType::all();
        $page = 'products';
        return view('admin.store.show', compact('product', 'product_types', 'page'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'product_type' => 'required|exists:product_types,id',
            'name_product' => 'required',
            'price_product' => 'required',
            'image_product' => 'sometimes|file|image'
        ], [
            'product_type.required' => 'Veuillez sélectionner un type de produits',
            'product_type.exists' => 'Ce type de produit n\'existe pas',
            'name_product.required' => 'Veuillez renseigner le nom du produit',
            'price_product.required' => 'Veuillez renseigner le prix du produit',
            'image_product.file' => 'Veuillez sélectionner un fichier',
            'image_product.image' => 'Erreur! Veuillez choisir une image'
        ]);

        $product->update([
            'product_type_id' => $request->get('product_type'),
            'name' => $request->get('name_product'),
            'price' => $request->get('price_product')
        ]);

        if (request('image_product')) {
            $old_image = $product->image;
            $product->update([
                'image' => request('image_product')->store('boutique/type'.$request->get('product_type'), 'public')
            ]);
            File::delete('storage/app/public/' . $old_image);
        }

        return redirect()->route('admin.store')->with('success', 'Le produit a été mdifié avec succès');
    }

    public function destroy(Product $product)
    {
        $product_image = $product->image;

        $product->delete();

        File::delete('storage/ap/public/' . $product_image);

        return back('success', 'Le poduit a été retiré avec succès');
    }

    public function storeProductType(Request $request)
    {
        $request->validate([
            'product_type' => 'required'
        ]);

        ProductType::create([
            'name' => $request->get('product_type')
        ]);

        return back()->with('success', 'Le type des produits a été ajouté avec succès');
    }
}
