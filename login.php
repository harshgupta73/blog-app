<?php
    include 'db.php';

    if($_SERVER["REQUEST_METHOD"]==="POST"){
        $name=$_POST['name'];
        $password=$_POST['password'];

        $sql=$conn->prepare('select password,id from user where name=?');
        $sql->bind_param('s',$name);
        $sql->execute();
        $sql->store_result();
        $sql->bind_result($db_password,$id);

        if($sql->fetch()){
    
    if(password_verify($password,$db_password)){
        $_SESSION['id']=$id;
        $_SESSION['name']=$name;
        header('Location:dashboard.php');
        exit();
    } 
    else{
        echo '<script>alert("Wrong password");</script>';
    }

} else {
    echo '<script>alert("User not found");</script>';
}
    }
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />

        <style>
            .login-link{
                color: white;
                text-decoration: underline;   
            }

            .login-link:hover{
                color:yellow;
            }
        </style>
    </head>

    <body class="bg-success">
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <div
                class="container col-5 border shadow rounded mt-5 p-5"
            >
                <form action="" method="POST">
                    <h1 class="text-center">Login with us!</h1>
                    
                    <div class="mb-3 mt-3">    
                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            id=""
                            aria-describedby="helpId"
                            placeholder="Username"
                        />
                    </div>

                    <div class="mb-3">
                        <input
                            type="password"
                            class="form-control"
                            name="password"
                            id=""
                            aria-describedby="helpId"
                            placeholder="Password"
                        />
                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Submit
                    </button>
                    <a href="register.php" class="login-link d-block mt-3 text-center">New User?Register!</a>
                </form>
            </div>
            <br>
            <br>
            <?php
                echo '
                <style>
                .move-text {
                    position: relative;
                    animation: slide 10s linear infinite;
                    white-space: nowrap;
                }

                @keyframes slide {
                    from { left: 100%; }
                    to { left: -100%; }
                }
                </style>

                <div class="move-text">📝 Blog App by Harshvardhan Gupta 📝</div>
                ';
            ?>
            
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
