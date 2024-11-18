<?php
// Include the M_Event model file
//require_once '../libraries/Controller.php';
//require_once '../config/config.php';
//require_once '../models/M_Event.php';

class ManagerEvent extends Controller
{
    

    public function __construct()
    {
        $this->eventModel = $this->model('M_Event2');
    }

    // Display the booking form
    public function index()
    {
                
                $this->view('manager/events/homepage');

               
        
     
    }

    public function v_index()
    {
                // Fetch all bookings from the model
                $Bookings = $this->eventModel->getAllBookings();

                // Pass data to view for displaying
                $data = ['bookings' => $Bookings];
                $this->view('manager/events/page1/page1', $data);

               
        
     
    }
    //when clicked the request button then handle this function
    public function gonext1(){
        $this->view('general-player/events/page2');
    }

    public function v1_index(){
        $Bookings = $this->eventModel->getAllBookings();

        // Pass data to view for displaying
        $data = ['bookings' => $Bookings];
        $this->view('general-player/events/page3', $data);

    }
 







    // Show all bookings for managers
    public function showAllBookings()
    {
        // Fetch all bookings from the model
        $allBookings = $this->eventModel->getAllBookings();

        // Pass data to view for displaying
        $data = ['bookings' => $allBookings];
        $this->view('manager/events/page1', $data);
    }

    public function deleteEvent($eventId) {
        // Check if eventId is set in the POST request
        if ($eventId) {
            

            // Instantiate Event model and call delete function
            
            $this->eventModel->deleteEventById($eventId);

            // Redirect or return a success response
            header("Location: ../../../views/general-player/events/page3.php"); // or to your desired page
            exit();
        } else {
            // Handle the error if eventId is not set
            echo "Error: eventId is missing cannot delete.";
        }
    }



    


    
}
