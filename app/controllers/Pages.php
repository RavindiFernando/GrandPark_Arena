<?php
    class Pages extends Controller{
        public function __construct() {
            $this->pagesModel = $this->model('M_Pages');
        }

        public function index() {
            
        } 

        public function about() {
            // Fetch users from the model
            $users = $this->pagesModel->getUsers();
            // Prepare data for the view
            $data = [
                'users' => $users
            ];
            // Load the view with data
            $this->view('v_about', $data);
        }
    }

