<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PeminjamanController extends Controller
{
    public function prosesPinjam($id)
    {
        return redirect()->back()->with('error', 'transaksinya lagi dibenerin, masih ada bug.');
    }
}
