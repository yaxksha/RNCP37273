<?php
 
    require_once(__DIR__ . "/../../core/AbstractController.php");
    
    class HomeController extends AbstractController {

    public function index() {
    
        
        $this->render('home', ['active' => 'home']);
    }
}