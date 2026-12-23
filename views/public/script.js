// 1. AJAX vehicle search (vehicle list page)
// escape text so it is safe inside HTML
function esc(text) {
    var d = document.createElement("div");
    d.textContent = text;
    return d.innerHTML.replace(/"/g, "&quot;");
}

var searchBox = document.getElementById("vehicleSearch");

if (searchBox) {
    searchBox.addEventListener("keyup", function () {
        var xhttp = new XMLHttpRequest();

        xhttp.onreadystatechange = function () {
            if (this.readyState == 4 && this.status == 200) {
                var list = JSON.parse(this.responseText);   // JSON text -> array
                var html = "";

                for (var i = 0; i < list.length; i++) {
                    html += '<div class="vehicle-box">' +
                        '<img src="' + esc(list[i].image) + '" alt="' + esc(list[i].name) + '">' +
                        '<h3>' + esc(list[i].name) + '</h3>' +
                        '<p>Model: ' + esc(list[i].model) + '</p>' +
                        '<p>Price: ৳ ' + Number(list[i].price).toLocaleString() + '</p>' +
                        '<a href="index.php?c=vehicle&a=details&id=' + list[i].id + '" class="primary-btn">View Details</a>' +
                        '</div>';
                }

                if (list.length == 0) {
                    html = "<p>No vehicle found.</p>";
                }
                document.getElementById("vehicleResults").innerHTML = html;
            }
        };

        xhttp.open("GET", "index.php?c=vehicle&a=search&q=" + encodeURIComponent(searchBox.value), true);
        xhttp.send();
    });
}

// 2. Client side check: password and confirm password (register page)
var registerForm = document.getElementById("registerForm");

if (registerForm) {
    registerForm.addEventListener("submit", function (event) {
        var password = document.getElementById("registerPassword").value;
        var confirmPassword = document.getElementById("confirmPassword").value;

        if (password != confirmPassword) {
            event.preventDefault();
            document.getElementById("confirmError").textContent = "Passwords do not match.";
        }
    });
}
