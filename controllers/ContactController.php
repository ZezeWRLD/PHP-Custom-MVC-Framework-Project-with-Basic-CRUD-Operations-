<?php
// controllers/ContactController.php
Namespace controllers;
require_once __DIR__ . '/../database.php';
class ContactController {
    public function index() {
        $title = 'Contact';
        try{
            view('contact', ['title' => $title]);
        }catch (\Exception $e) {
            error_log("EXCEPTION: " . $e->getMessage());
        }

    }
}
/*$ContactController = new ContactController();
$ContactController -> index(); */