<?php

namespace App\Controllers;

class ReceiptController extends BaseController
{
    public function index()
    {
        return view('fe_receipt'); 
    }
    public function downloadSuccess()
    {
        return view('fe_receipt-success'); 
    }
}
