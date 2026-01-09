<?php
// controllers/AboutController.php
Namespace controllers;
require_once __DIR__ . '/../database.php';
class AboutController{
    public function index(){
        $title = 'About';
        try{
            view('about', ['title' => $title]);
        } catch (\Exception $e) {
            error_log("EXCEPTION: " . $e->getMessage());
        }

    }
}

/*$AboutController = new AboutController();
$AboutController->index(); */