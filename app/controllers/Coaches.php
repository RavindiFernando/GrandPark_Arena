<?php
    class Coaches extends Controller{
        private $coachesModel;
        public function __construct(){
            $this->coachesModel = $this->model('M_Coaches');
        }

        public function index(){
            try {
                $coaches = $this->coachesModel->getCoaches();
                $data = ['coaches' => $coaches];
        
                $userRole = $this->getUserRole();
        
                if ($userRole === 'Manager') {
                    $this->view('manager/sessions/manageCoaches', $data);
                } else {
                    $this->view('general-player/sessions/coachesList', $data);
                }
            } catch (Exception $e) {
                // Handle error appropriately
                $data = ['error' => 'Unable to fetch coaches'];
                $this->view('errors/error', $data);
            }
        }
        
        private function getUserRole() {
            // Implement your user role checking logic here
            // This could involve checking session data, JWT tokens, etc.
            return isset($_SESSION['user_role']) ? $_SESSION['user_role'] : null;
        }

        public function show() {
            
        }
    }