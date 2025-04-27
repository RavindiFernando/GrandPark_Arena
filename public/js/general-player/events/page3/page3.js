function showContent(tabId) {
    
    const tabs = document.querySelectorAll('.tab');
    tabs.forEach(tab => {
        tab.classList.remove('active');
    });

    
    const contents = document.querySelectorAll('.tab-content');
    contents.forEach(content => {
        content.classList.remove('active-content');
    });

    const activeTab = document.getElementById(tabId);
    activeTab.classList.add('active');

    
    const activeContent = document.getElementById(`${tabId}-content`);
    activeContent.classList.add('active-content');
}



  
        
        let currentSelectedRow = null;
    
        
        function showPopup(event) {
            currentSelectedRow = event.target.closest('.table-row2');
    
            if (currentSelectedRow) {
                const date = currentSelectedRow.querySelector('.head1.date').textContent.trim();
                const time = currentSelectedRow.querySelector('.head1.time').textContent.trim();
                const type = currentSelectedRow.querySelector('.type').textContent.trim();
                const venue = currentSelectedRow.querySelector('.venue').textContent.trim();
                const status = currentSelectedRow.querySelector('.status').textContent.trim();
                const paymentStatus = currentSelectedRow.querySelector('.payment').textContent.trim();
                const payment = currentSelectedRow.querySelector('.pay').textContent.trim();
    
                
                
                document.querySelector('.month-year').textContent = date;
                document.querySelector('.type').textContent = type;
                document.querySelector('.location').textContent = venue;
                document.querySelector('.price').textContent = payment;
    
                const popup = document.getElementById('popup');
                popup.style.display = 'flex';
    
 
            }
        }
    
        
        function dis(event) {
            if (currentSelectedRow) {
                const date = currentSelectedRow.querySelector('.head1.date').textContent.trim();
                const time = currentSelectedRow.querySelector('.head1.time').textContent.trim();
                const type = currentSelectedRow.querySelector('.type').textContent.trim();
                const venue = currentSelectedRow.querySelector('.venue').textContent.trim();
                const status = currentSelectedRow.querySelector('.status').textContent.trim();
                const paymentStatus = currentSelectedRow.querySelector('.payment').textContent.trim();
                const payment = currentSelectedRow.querySelector('.pay').textContent.trim();
                const paymentButton = currentSelectedRow.querySelector('.button-primary1');
                const eventId = paymentButton.id;
        
    
                
                const sessionDetails = {
                    date: date,
                    time: time,
                    type: type,
                    venue: venue,
                    status: status,
                    paymentStatus: paymentStatus,
                    payment: payment
                };
                localStorage.setItem('sessionDetails', JSON.stringify(sessionDetails));
    
              
                        window.location.href = `/GPA-FrontEnd/EventController/event_payment?eventId=${eventId}`;

   
                    



            } else {
                console.log('No selected row');
            }
        }
    
        function closePopup(event) {
           
            const popup = document.getElementById('popup');
            popup.style.display = 'none';
        }
    
      
        function updatePaymentButtons() {
            const rows = document.querySelectorAll('.table-row2');
            rows.forEach(row => {
                const statusCell = row.querySelector('.status'); 
                const paymentButton = row.querySelector('.button-primary1'); 
                const paymentCell = row.querySelector('.payment');
                const button=row.querySelector('.cancel-button');
    
                if (statusCell && paymentButton && paymentCell) {
                    const status = statusCell.textContent.trim(); 
                    const payment = paymentCell.textContent.trim();
   
                        if ( payment === 'Pending') {
                            paymentButton.style.display = 'inline-block'; 
                        }
                        
                        else{
                            paymentButton.style.visibility = 'hidden';
                        }
                }
            });
        }
    
       
document.addEventListener('DOMContentLoaded', function () {
    const upcomingButton = document.getElementById('upcoming-button');
    const completedButton = document.getElementById('completed-button');
    const completButton = document.getElementById('complet-button');
    const cancelledButton = document.getElementById('cancelled-button'); 
    const upcomingSection = document.getElementById('upcoming-section');
    const completedSection = document.getElementById('completed-section');
    const completedSection2 = document.getElementById('completed-section2');
    const cancelledSection = document.getElementById('cancelled-section'); 

    upcomingButton.addEventListener('click', () => {
        upcomingSection.style.display = 'block';
        completedSection.style.display = 'none';
        completedSection2.style.display = 'none';
        cancelledSection.style.display = 'none'; 
        upcomingButton.classList.add('active');
        completedButton.classList.remove('active');
        completButton.classList.remove('active');
        cancelledButton.classList.remove('active'); 
    });

    completedButton.addEventListener('click', () => {
        completedSection.style.display = 'block';
        upcomingSection.style.display = 'none';
        completedSection2.style.display = 'none';
        cancelledSection.style.display = 'none'; 
        completedButton.classList.add('active');
        upcomingButton.classList.remove('active');
        completButton.classList.remove('active');
        cancelledButton.classList.remove('active'); 
    });

    completButton.addEventListener('click', () => {
        completedSection2.style.display = 'block';
        upcomingSection.style.display = 'none';
        completedSection.style.display = 'none';
        cancelledSection.style.display = 'none'; 
        completButton.classList.add('active');
        upcomingButton.classList.remove('active');
        completedButton.classList.remove('active');
        cancelledButton.classList.remove('active'); 
    });

    
    cancelledButton.addEventListener('click', () => {
        cancelledSection.style.display = 'block';
        upcomingSection.style.display = 'none';
        completedSection.style.display = 'none';
        completedSection2.style.display = 'none';
        cancelledButton.classList.add('active');
        upcomingButton.classList.remove('active');
        completedButton.classList.remove('active');
        completButton.classList.remove('active');
    });

   
    const paymentProcessButton = document.querySelector('.paying');
    paymentProcessButton.addEventListener('click', dis);

 
    updatePaymentButtons();
});

    
        function showPopup1(event, eventId, status, payStatus) {
            console.log("eventId is:", eventId);
            const popup = document.getElementById("popupOverlay");
            popup.style.display = "flex";
        
            const row = event.target.closest('.table-row2');
                
    const cancellationReasonDiv = document.querySelector('.cancellation-reason');
    
   
    if (status === 'confirmed' && payStatus === 'paid') {
        cancellationReasonDiv.style.display = 'block';
    } else {
        cancellationReasonDiv.style.display = 'none';
    }
        
            if (row) {
                const date = row.querySelector('.head1.date').textContent;
                const venue = row.querySelector('.venue').textContent;
                const price = row.querySelector('.pay').textContent;
                const type1 = row.querySelector('.type').textContent;
                const time1 = row.querySelector('.time').textContent;
                const status1 = row.querySelector('.status').textContent;
                const paymentStatus = row.querySelector('.payment').textContent.trim();
        
                const popupContainer = popup.querySelector('.popup-container');
                popupContainer.querySelector('.location').textContent = venue;
                popupContainer.querySelector('.price').textContent = price;
                popupContainer.querySelector('.typing').textContent = type1;
                popupContainer.querySelector('.dating').textContent = date;
                popupContainer.querySelector('.timing').textContent = time1;
                popupContainer.querySelector('.staying').textContent = status1;
        
                const cancelButton = document.getElementById("clicking2");
                cancelButton.replaceWith(cancelButton.cloneNode(true));
                const newCancelButton = document.getElementById("clicking2");
        
                newCancelButton.addEventListener("click", function() {
                    if (paymentStatus === 'Paid' && status1 != 'Refunded') {
                        updateToRefunded(eventId);
                    } else {
                        deleteBookingFromDatabase(eventId);
                    }
                    popup.style.display = "none";
                });
            } else {
                console.error("Row not found.");
            }
        }
        
      
function updateToRefunded(eventId) {
    
    const cancelReason = document.getElementById('cancelReason').value.trim();
    
    fetch('http://localhost/GPA-FrontEnd/EventController/updateToRefunded', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ 
            eventId: eventId,
            cancelReason: cancelReason 
        })
    })
    .then(response => {
        return response.text().then(text => {
            try {
                
                if (text.includes('}{')) {
                    text = text.substring(0, text.indexOf('}')+1);
                }
                return JSON.parse(text);
            } catch (e) {
                
                if (text.includes('"success":true')) {
                    return { success: true };
                }
                throw e;
            }
        });
    })
    .then(data => {
        if (data.success) {
            
            fetch('http://localhost/GPA-FrontEnd/EventController/setDeleteMessage', {
                method: 'POST'
            })
            .then(() => {
               
                window.location.reload();
                localStorage.setItem('activeTab', 'upcoming');
            })
            .catch(error => {
                console.error("Error setting delete message:", error);
                window.location.reload();
            });
        }
    })
    .catch(error => {
        console.error("Error:", error);
    });
}

        
        
        
        

        
        

    
        function deleteBookingFromDatabase(eventId) {
            fetch('http://localhost/GPA-FrontEnd/EventController/deleteEvent2', {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ eventId: eventId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    
                    fetch('http://localhost/GPA-FrontEnd/EventController/setDeleteMessage', {
                        method: 'POST'
                    }).then(() => {
                        window.location.reload(); 
                    });
                }
            })
            .catch(error => console.error("Error:", error));
        }
        
        
        
        
        
        document.getElementById('openPopup').addEventListener('click', function () {
            document.getElementById('popupOverlay').style.display = 'flex';
        });
        
        
        document.getElementById('closePopup').addEventListener('click', function () {
            document.getElementById('popupOverlay').style.display = 'none';
        });

        document.getElementById('closePopup').addEventListener('click', function () {
            document.getElementById('popupOverlay').style.display = 'none';
        });
       
        
        function hideModal() {
            const modal = document.querySelector('.cancelationModal');
            modal.style.display = 'none';
        }
        
        
        
        function showSuccessMessage(message) {
            const alert = document.querySelector('.alert-success');
            const messageSpan = document.getElementById('success-message');
            messageSpan.textContent = message;
            alert.style.display = 'block';
            
            setTimeout(() => {
                alert.style.opacity = '0';
                setTimeout(() => {
                    alert.style.display = 'none';
                    alert.style.opacity = '1';
                }, 500);
            }, 3000);
        }

    
 