<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('home');
    }

    public function tes()
    {
        return view('tes');
    }
    public function form()
    {
        $data = array(
            'namadepan' => $this->request->getPost('fname'),
            'namabelakang' => $this->request->getPost('lname')
        );
        return view('form', $data);
    }
    public function WEB1()
    {
        return view('WEB1');
    }
}
