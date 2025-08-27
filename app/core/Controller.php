<?php

class Controller
{
    public function view($view, $data = [])
    {
        require_once $_SERVER['DOCUMENT_ROOT'] . '/app/views/' . $view . '.php';
    }

    public function model($file, $model)
    {
        $file = ucfirst($file);
        require_once $_SERVER['DOCUMENT_ROOT'] . "/app/models/{$file}/{$model}.php";
        return new $model;
    }
}
