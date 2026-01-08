<?php
session_start();

include("koneksi.php");

if(isset($_SESSION["username"])){
    header("location:admin.php");
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Login | Tugas Pemograman Berbasis Web</title>
        <link rel="icon" href="/assets/img/logo.png" />

        <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous"
        />

        <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        />
    </head>

    <body style="background-color: #ffa4a4">

    <div class="container mt-5 pt-5">
        <div class="row">
            <div class="col-12 col-sm-8 col-md-6 m-auto">
                <div class="card border-0 shadow rounded-5">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="bi bi-person-circle h1 display-4"></i>
                            <p>Welcome to My Daily Journal</p>
                            <hr />
                        </div>
                        <form action="" method="post" id="loginForm">
                            <input
                                type="text"
                                name="user"
                                id="user"
                                class="form-control my-4 py-2 rounded-4"
                                placeholder="Username"
                            />
                            <input
                                type="password"
                                name="pass"
                                id="pass"
                                class="form-control my-4 py-2 rounded-4"
                                placeholder="Password"
                            />
                            <div class="text-center my-3 d-grid">
                                <button class="btn btn-danger rounded-4">Login</button>
                            </div>
                            <p id="errorMsg" class="text-danger"></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $userInput = $_POST['user'];
            $passInput = $_POST['pass'];

        if ($userInput == "") {
            echo "Username tidak boleh kosong!";
            exit;
        }
        if ($userInput != $_POST['user']) {
            echo "Username salah!";
            exit;
        }
        if ($passInput == "") {
            echo "Password tidak boleh kosong!";
            exit;
        }
        if ($passInput != $_POST['pass']) {
            echo "Password Salah!";
            exit;
        }
        $username = $userInput; 
        $password = md5($passInput);

        $stmt = $conn->prepare(
            "SELECT * 
            FROM user 
            WHERE username=? AND password=?");

        $stmt->bind_param("ss", $username, $password);

        $stmt->execute();

        $hasil = $stmt->get_result();

        $row = $hasil->fetch_array(MYSQLI_ASSOC);

        if (!empty($row)) { 
            $_SESSION["username"] = $username;
            header("location:admin.php");
        } else {
            header("location:login.php");
        }
    };
    ?>

    <script>
        document.getElementById("loginForm").addEventListener("submit", function(event) {
        const user = document.getElementById("user").value.trim();
        const pass = document.getElementById("pass").value.trim();
        const errorMsg = document.getElementById("errorMsg");

        errorMsg.textContent = "";

        if (user === "") {
            errorMsg.textContent = "Username tidak boleh kosong!";
            event.preventDefault();
            return;
        }

        if (user !== "admin") {
            errorMsg.textContent = "Username Salah!";
            event.preventDefault();
            return;
        }

        if (pass === "") {
            errorMsg.textContent = "Password tidak boleh kosong!";
            event.preventDefault();
            return;
        }

        if (pass !== "123456") {
            errorMsg.textContent = "Password Salah!";
            event.preventDefault();
            return;
        }
    });
    </script>

        <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous">
        </script>
    </body>
</html>