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
    xhr.open('POST', 'delete.php', true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        document.getElementById('result').innerHTML = this.responseText;
         // Reload the page to reflect changes
        location.reload();
    };
    xhr.send('id=' + id);
}

function resetTable() {
    window.location.href = 'event.php';
}