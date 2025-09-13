<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Product\Color;
use App\Models\Product\Product;
use App\Models\Product\ProductColor;
use App\Models\Product\ProductLayer;
use App\Models\Product\ProductSize;
use Illuminate\Http\Request;

class ProductController extends Controller
{

 
    public function list(Request $req)
    {
        $layer   = $req->layer;
        $colorId = $req->colorId;

        $types = (new ProductLayer())->getList();
        $color = (new Color())->getList();

        $list = (new Product())->getFrontList($layer);



        $productColor = null;
        $size = null;

        // 如果有產品
        if (!empty($list) && sizeof($list) > 0) {
            foreach ($list as $data) {
                // 產品顏色
                $productColor[$data->id] = (new ProductColor())->getList($data->id);

                // 產品尺寸
                $size[$data->id] = (new ProductSize())->getList($data->id);
            }
        }

        return view("front.product.list", compact("types", "color", "list", "productColor", "size"));


    }

    


}
