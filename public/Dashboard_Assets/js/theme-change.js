document.addEventListener("DOMContentLoaded", function () {
    let chnage_theme = document.getElementById("chnage_theme");
    if (!chnage_theme) return;

    if (localStorage.getItem("theme") === "dark") {
        document.body.classList.add("dark-mode");
        chnage_theme.innerHTML = `<i class="bi bi-moon-fill"></i>`;
    } else {
        chnage_theme.innerHTML = `<i class="bi bi-sun-fill"></i>`;
    }

    chnage_theme.addEventListener("click", () => {
        document.body.classList.toggle("dark-mode");

        if (document.body.classList.contains("dark-mode")) {
            localStorage.setItem("theme", "dark");
            chnage_theme.innerHTML = `<i class="bi bi-moon-fill"></i>`;
        } else {
            localStorage.setItem("theme", "light");
            chnage_theme.innerHTML = `<i class="bi bi-sun-fill"></i>`;
        }
    });
});
let burger_btn = document.querySelector('.burger-btn');
let sidebar = document.querySelector('.sidebar');
let close_btn = document.querySelector('#sidebarCloseBtn');
burger_btn.addEventListener('click',()=>{
   sidebar.classList.add("open")
})
close_btn.addEventListener("click",()=>{
    sidebar.classList.remove("open")
})
