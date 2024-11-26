<?php
    class Common extends Controller{
        private $commonModel;
        public function __construct(){
            //$this->commonModel = $this->model('M_Coaches');
        }

        public function index(){
            // Fetch all inventory items
            $this->view('common/notify');
        }


 
    }