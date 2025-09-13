<?php

namespace App\Http\Controllers\Front\Order;

use App\Http\Controllers\Controller;
use App\Models\Order\OrderTemp;
use App\Models\Product\Product;
use App\Models\Product\ProductSize;
use Illuminate\Http\Request;

class ShopCartController extends Controller
{
    // ➕ 加入購物車
    public function addCart(Request $req)
    {
        $sessionId = session()->getId();
        $memberId  = session()->get("memberId");

        $productId = $req->productId;
        $colorId   = $req->colorId;
        $sizeId    = $req->sizeId;
        $qty       = $req->qty;

        $temp = (new OrderTemp())->getProduct($memberId, $sessionId, $productId, $colorId, $sizeId);

        if (!empty($temp)) {
            $temp->qty += $qty;
            $temp->update();
        } else {
            $product = Product::find($productId);

            $temp = new OrderTemp();
            $temp->sessionId = $sessionId;
            $temp->memberId  = $memberId;
            $temp->productId = $productId;
            $temp->colorId   = $colorId;
            $temp->sizeId    = $sizeId;
            $temp->price     = $product->salePrice;
            $temp->qty       = $qty;
            $temp->save();
        }

        $list   = $this->refreshCart($memberId, $sessionId);
        $totals = $this->calculateTotals($list);

        return response()->json([
            "status"  => "success",
            "cartNum" => session("cartNum"),
            "totals"  => $totals
        ]);
    }

    // 🛒 取得購物車內容 (for header / 小浮窗)
    public function getCart()
    {
        $memberId  = session()->get("memberId");
        $sessionId = session()->getId();

        $list   = $this->refreshCart($memberId, $sessionId);
        $totals = $this->calculateTotals($list);

        $html = view("front.order.temp.cart", compact("list"))->render();

        return response()->json([
            "html"    => $html,
            "cartNum" => session("cartNum"),
            "totals"  => $totals
        ]);
    }

    // 📄 購物車頁面
    public function list()
    {
        $memberId = session()->get("memberId");
        if (empty($memberId)) {
            return redirect("/member/login");
        }

        $list = (new OrderTemp())->getCart($memberId, "");
        $size = [];
        foreach ($list as $data) {
            $size[$data->productId] = (new ProductSize())->getList($data->productId);
        }

        $totals = $this->calculateTotals($list);

        return view("front.order.temp.list", compact("list", "size", "totals"));
    }

    // ✏️ 更新購物車項目
    public function update(Request $req)
    {
        $id      = $req->id;
        $colorId = $req->colorId;
        $sizeId  = $req->sizeId;
        $qty     = $req->qty;

        $temp = OrderTemp::find($id);
        if (!$temp) {
            return response()->json(["error" => "找不到購物車項目"], 404);
        }

        if (!empty($colorId)) $temp->colorId = $colorId;
        if (!empty($sizeId))  $temp->sizeId  = $sizeId;

        $temp->qty = $qty;
        $temp->update();

        $list   = $this->refreshCart(session("memberId"), session()->getId());
        $totals = $this->calculateTotals($list);

        return response()->json([
            "status"  => "updated",
            "cartNum" => session("cartNum"),
            "totals"  => $totals
        ]);
    }

    // ❌ 刪除購物車項目
    public function remove(Request $req)
    {
        $id = $req->id;
        $temp = OrderTemp::find($id);

        if ($temp) {
            $temp->delete();
        }

        $list   = $this->refreshCart(session("memberId"), session()->getId());
        $totals = $this->calculateTotals($list);

        return response()->json([
            "status"  => "deleted",
            "cartNum" => session("cartNum"),
            "totals"  => $totals
        ]);
    }

    // 🔄 共用：更新 Session
    private function refreshCart($memberId, $sessionId)
    {
        $list = (new OrderTemp())->getCart($memberId, $sessionId);
        session()->put("cart", $list);
        session()->put("cartNum", $list->sum("qty"));
        return $list;
    }

    // 💰 共用：計算金額
    private function calculateTotals($list)
    {
        $subtotal = $list->sum(fn($item) => $item->qty * $item->price);

        // ⚠️ 這裡先寫死，之後可依會員資格 / 活動 / 配送方式動態計算
        $vipDiscount = 58;
        $coupon      = 80 + 100;
        $shipping    = 60 + 80 + 250;
        $codFee      = 30;

        $grandTotal = $subtotal - $vipDiscount - $coupon + $shipping + $codFee;

        return [
            "subtotal"   => $subtotal,
            "vipDiscount" => $vipDiscount,
            "coupon"     => $coupon,
            "shipping"   => $shipping,
            "codFee"     => $codFee,
            "grandTotal" => $grandTotal,
        ];
    }
}
