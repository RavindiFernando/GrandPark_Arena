<?php
    class ManagerSessions extends Controller{
        private $managerSessionsModel;
        public function __construct(){
            $this->managerSessionsModel = $this->model('M_ManagerSessions');
        }

        public function index(){
            $upcomingSessions = $this->managerSessionsModel->getUpcomingManagerSessions();
            $completedSessions = $this->managerSessionsModel->getCompletedManagerSessions();
            $cancelledSessions = $this->managerSessionsModel->getCancelledManagerSessions();

            $data = [
                'upcomingSessions' => $upcomingSessions,
                'completedSessions' => $completedSessions,
                'cancelledSessions' => $cancelledSessions
            ];

            // Load the view
            $this->view('manager/sessions/manager-sessions', $data);
        }
        
    
    }