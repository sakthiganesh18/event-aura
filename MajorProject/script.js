let menu = document.querySelector('#menu-btn');
let navbar = document.querySelector('.header .navbar');
let login = document.querySelector('.auth-dropdown');
let logincon = document.querySelector('.auth-dropdown-content');

menu.onclick = () =>{
    menu.classList.toggle('fa-times');
    navbar.classList.toggle('active');
    login.classList.toggle('active');
    logincon.classList.toggle('active');
};
