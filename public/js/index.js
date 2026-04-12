const btn = document.getElementById("menu-toggle");
const nav_mobile = document.getElementById("nav-mobile");

btn.addEventListener("click", function() {
    nav_mobile.classList.toggle("open");
});
