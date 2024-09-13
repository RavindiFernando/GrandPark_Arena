<?php
    class Users extends Controller {
        public function _construct() {
            $this->userModel = $this->model('M_Users');
        }

        public function register() {
        }

        public function login() {
            if($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Form is dubmitting
            }
            else{
            // Initial form

                $data = [
                    'email' => '',
                    'password' => '',

                    'email_err' => '',
                    'password_err' => ''
                ];
            

            // Load view
            }
        }
    }
?>