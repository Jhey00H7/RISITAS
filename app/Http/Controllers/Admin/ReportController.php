<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function sales()
    {
        return view('admin.reports.index');
    }

    public function products()
    {
        return view('admin.reports.index');
    }
}
