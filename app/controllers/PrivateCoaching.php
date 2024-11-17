<?php
    class PrivateCoaching extends Controller{
        public function __construct(){
            $this->privateCoachingModel = $this->model('M_PrivateCoaching');
        }

        public function index(){
            // Fetch all inventory items
            $privateCoaching = $this->privateCoachingModel->getPrivateCoaching();
            // Pass data to the view
            $data = ['privateCoaching' => $privateCoaching];

            // Load the view
            $this->view('general-player/sessions/privateCoaching', $data);
        }
        public function create(){
            $data = [];
            $this->view('general-player/sessions/coachesList', $data);
        }

        public function show() {
            
        }
    }