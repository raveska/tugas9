function doLogin() {

    let username =
    document.getElementById('username').value.trim();

    let password =
    document.getElementById('password').value.trim();

    if(username === "admin" &&
    password === "12345"){

        alert("Login Berhasil!");

        document.getElementById('nav-login-item')
        .classList.add('d-none');

        document.getElementById('nav-logout-item')
        .classList.remove('d-none');

        document.getElementById('user-badge')
        .innerHTML =
        '👤 Admin (Administrator)';

    }else{

        alert("Username atau Password Salah!");

    }

}