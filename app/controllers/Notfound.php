<?php

class Notfound extends Controller
{
    public $model_name = "Home";
    public function index()
    {
        $data['judul'] = 'UNIMASOFT';
        $this->view('notfound', $data);
    }
}
