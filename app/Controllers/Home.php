<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('index');
    }
    public function leaders(): string
    {
        return view('leaders');
    }
    public function mission(): string
    {
        return view('mission');
    }
    public function history(): string
    {
        return view('history');
    }
    public function location(): string
    {
        return view('location');    
    }        
}
