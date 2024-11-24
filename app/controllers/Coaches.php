<?php
    class Coaches extends Controller{
        private $coachesModel;
        public function __construct(){
            $this->coachesModel = $this->model('M_Coaches');
        }

        public function index(){
            // Fetch all inventory items
            $coaches = $this->coachesModel->getCoaches();
            // Pass data to the view
            $data = ['coaches' => $coaches];

            // Load the view
            $this->view('general-player/sessions/coachesList', $data);
        }
        public function create(){
            $data = [];
            $this->view('general-player/sessions/coachesList', $data);
        }

        public function show() {
            
        }
    }