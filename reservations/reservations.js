function searchById() {
    var id = document.getElementById('searchId').value;
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'search.php', true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        document.getElementById('eventsTableBody').innerHTML = this.responseText;
    };
    xhr.send('id=' + id);
}

function deleteById() {
    var id = document.getElementById('deleteId').value;
    var xhr = new XMLHttpRequest();
    
    // Properly capture the confirmation result
    var isConfirmed = confirm('Are you sure you want to delete this?');
    
    // Only proceed with the request if the user confirms
    if (isConfirmed) {
        xhr.open('POST', 'delete.php', true);
        xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
        
        xhr.onload = function() {
            // Update the result div with the response from delete.php
            document.getElementById('result').innerHTML = this.responseText;
            
            // Always show an alert, regardless of whether the ID exists or not
            alert('Reservation has been deleted.');
            location.reload(); // Reload the page to reflect changes
        };
        
        // Send the request with the ID
        xhr.send('id=' + id);
    }
}


function resetTable(){
    window.location.href = 'reservations.php';
}