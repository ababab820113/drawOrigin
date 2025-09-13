<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Member\Member;
use App\Models\Order\OrderTemp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    // 顯示登入頁
    public function login(Request $req)
    {
        $cart = $req->cart;
        return view("front.member.login", compact("cart"));
    }

    // 處理登入
    public function doLogin(Request $req)
    {
        $email = $req->email;
        $pwd   = $req->pwd;
        $code  = $req->code;
        $cart  = $req->cart;

        // 驗證碼
        if (!captcha_check($code)) {
            echo "code";
            exit;
        }

        // 找會員
        $mem = Member::where('email', $email)->first();
        if (!$mem || $pwd !== $mem->pwd) {  // ✅ 直接比對純文字
            echo "error";
            exit;
        }

        // 寫入 session
        session()->put("memberId", $mem->id);

        // 更新購物車
        (new OrderTemp())->updateMemberCart($mem->id, session()->getId());

        // 回傳導向頁
        echo !empty($cart) ? "/shopCart/list" : "/member/home";
    }

    // 註冊
    public function save(Request $req)
    {
        $email = $req->userEmail;
        $mem = Member::where('email', $email)->first();

        if (!empty($mem)) {
            echo "exist";
            exit;
        }

        if (!captcha_check($req->userCode)) {
            echo "code";
            exit;
        }

        $member = new Member();
        $member->email = $email;
        $member->pwd = $req->pwd1;   
        $member->userName = $req->userName;
        $member->save();

        session()->put("memberId", $member->id);

        echo "/member/home";
    }

    // 登出
    public function logout()
    {
        session()->forget("memberId");
        return redirect("/");
    }

    // 會員首頁
    public function home()
    {
        return view("front.member.home");
    }


    // 顯示註冊頁
    public function join()
    {
        return view("front.member.join");
    }
}
