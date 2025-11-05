<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
        return view('admin.home');
    }

    public function lessons()
    {
        return view('admin.lesson.form');
    }

    public function users()
    {
        return view('admin.users.index');
    }

    public function reports()
    {
        return view('admin.reports.index');
    }
}
