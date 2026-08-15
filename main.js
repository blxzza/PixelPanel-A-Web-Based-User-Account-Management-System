function loadHTML(id, file) {
fetch(file)
.then(response => response.text())
.then(data => {
document.getElementById(id).innerHTML = data;
});
}

loadHTML("sidebar","includes/sidebar.html");
loadHTML("topbar","includes/topbar.html");
loadHTML("navbar","includes/navbar.html");