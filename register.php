<?php
    include 'db.php';

    if($_SERVER["REQUEST_METHOD"]==="POST"){
        $name=$_POST['name'];
        $email=$_POST['email'];
        $password=password_hash($_POST['password'],PASSWORD_DEFAULT);
        $cpassword=$_POST['cpassword'];

        if($_POST['password']==$cpassword){
            $sql=$conn->prepare('insert into user(name,email,password) values(?,?,?)');
            $sql->bind_param('sss',$name,$email,$password);
            if($sql->execute()){
                header('Location:login.php');
            }
        }
        else{
            echo '<script>alert("password does not match");</script>';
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
            .login-link {
                color: white;
                text-decoration: underline;
            }

            .login-link:hover {
                color: yellow;
                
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
                    <h1 class="text-center">Register with us!</h1>
                    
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
                            type="email"
                            class="form-control"
                            name="email"
                            id=""
                            aria-describedby="helpId"
                            placeholder="Email"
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

                    <div class="mb-3">
                        <input
                            type="password"
                            class="form-control"
                            name="cpassword"
                            id=""
                            aria-describedby="helpId"
                            placeholder="Confirm Password"
                        />
                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Submit
                    </button>
                    
                    <a href="login.php" class="login-link d-block mt-3 text-center">Alreay a User?Login!</a>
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
