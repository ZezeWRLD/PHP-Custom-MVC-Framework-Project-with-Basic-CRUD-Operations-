<?php
// controllers/IndexController.php
Namespace controllers;
require_once __DIR__ . '/../database.php';
use core\Response;
class HomeController{
    public function index(){
        $db = connectToDatabase();
        $posts = fetchAllPosts($db);
        $title = 'Home';
        try{
            view('notes', [
                'title' => $title,
                'posts' => $posts
            ]);
        }catch(\Exception $e){
            error_log("EXCEPTION: " . $e->getMessage());
        }

    }
}

/*$controller = new HomeController();
$controller->index(); */


