<?php
// controllers/IndexController.php
Namespace controllers\notes;
require_once __DIR__ . '/../../database.php';

use core\Response;
use core\Validator;

class IndexController{
    public function index(){
        $db = connectToDatabase();
        $notes = fetchAllNotes($db);
        $title = 'Notes';

        try{
            view('notes/index', [
                'title' => $title,
                'notes' => $notes
            ]);
        }catch(\Exception $e){
            error_log("EXCEPTION: " . $e->getMessage());
        }

    }
}
