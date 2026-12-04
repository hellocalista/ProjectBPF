<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use app\models\PesananItems;
class PesananItemController extends Controller
{
    public function index()
    {
        return view ('pages.pesananItem.index');
    }
}
