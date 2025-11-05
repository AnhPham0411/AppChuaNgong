<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Trang chủ
     */
    public function index()
    {
        // Trả về view resources/views/home.blade.php
        return view('user/homepage/home');
    }

    /**
     * Trang bài tập
     */
    public function exercises()
    {
        return view('trangbaitap');
    }

    /**
     * Trang tiến độ
     */
    // public function progress()
    // {
    //     return view('tien-do');
    // }

    /**
     * Trang hồ sơ
     */
    public function profile()
    {
        return view('ho-so');
    }
}
