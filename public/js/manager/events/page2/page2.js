function showContent(tabId) {
    
    const tabs = document.querySelectorAll('.tab');
    tabs.forEach(tab => {
        tab.classList.remove('active');
    });


    const contents = document.querySelectorAll('.tab-content');
    contents.forEach(content => {
        content.classList.remove('active-content');
    });


    const activeTab = document.getElementById(`${tabId}-tab`);
    activeTab.classList.add('active');

    
    const activeContent = document.getElementById(`${tabId}-content`);
    activeContent.classList.add('active-content');
}

function print(button) {
    
    const row = button.closest('.table-row');

   
    const inputField = row.querySelector('.amount-input');
    
    
    const result = inputField.value;

 
    const outputDiv = row.querySelector('.output1');
    outputDiv.innerHTML = result;

    
    inputField.style.display = 'none';
    button.style.display = 'none';
    
    
    const editButton = row.querySelector('.edit-button');
    editButton.style.display = 'inline-block';
}

function validateRow(button) {
    
    var row = button.closest('.table-row');
  
    var input = row.querySelector('.amount-input');
    
   
    if (input.value.trim() === '') {
        alert('Please enter an amount.');
        return false;
    } else {
        
        print(button);
    }
}

function editRow(button) {
   
    const row = button.closest('.table-row');

   
    const inputField = row.querySelector('.amount-input');
    const setButton = row.querySelector('.accept-button1');
    
   
    const outputDiv = row.querySelector('.output1');


    inputField.style.display = 'inline-block';
    setButton.style.display = 'inline-block';
    
   
    outputDiv.innerHTML = '';

    
    button.style.display = 'none';
}
