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

        public function netBooking() {
            // Load the view
            require_once APPROOT . '/views/general-player/sessions/netBooking.php';
        }

    // In PagesController.php or a relevant controller
    public function academystore()
    {
        // Load the academystore.php file as a view
        require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/app/views/academy-player/academy/academystore.php';

    }

    public function orderhistory()
    {
        // Load the academystore.php file as a view
        require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/app/views/academy-player/academy/orderhistory.php';

    }
    public function viewcart()
    {
        // Load the academystore.php file as a view
        require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/app/views/academy-player/academy/cart.php';

    }
    public function academyplayerhome()
    {
        // Load the academystore.php file as a view
        require_once $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/app/views/academy-player/academy/academyplayerhomepage.php';

    }

    
}
