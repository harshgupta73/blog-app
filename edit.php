<?php
    include 'db.php';
    if(!isset($_SESSION['id'])){
        header('Location:login.php');
    }

    if(isset($_GET['id'])){
        $id=$_GET['id'];
        $sql=$conn->prepare('select * from blog where id=?');
        $sql->bind_param('i',$id);
        $sql->execute();
        $edit=$sql->get_result()->fetch_assoc();
    }
    if($_SERVER["REQUEST_METHOD"]==="POST"){
        $title=$_POST['title'];
        $image_name=$_FILES['image']['name'];
        $content=$_POST['content'];
        //$user_id=$_SESSION['id'];
        if(!empty($_FILES['image']['name'])){
            move_uploaded_file($_FILES['image']['tmp_name'],"uploads/$image_name");
            $sql=$conn->prepare('update blog set title=?,image=?,content=? where id=?');
            $sql->bind_param('sssi',$title,$image_name,$content,$id);
        }
        else{
            $sql=$conn->prepare('update blog set title=?,content=? where id=?');
            $sql->bind_param('ssi',$title,$content,$id);   
        }
       
        
        if($sql->execute()){
            header('Location:dashboard.php');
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
    </head>

    <body class="bg-dark">
        <header>
            <!-- place navbar here -->
             <nav
                class="navbar navbar-expand-sm navbar-dark bg-black text-light"
             >
                <div class="container">
                    <a class="navbar-brand" href="dashboard.php">Blog</a>
                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="addblog.php" aria-current="page"
                                    >➕AddBlog
                                    <span class="visually-hidden">(current)</span></a
                                >
                            </li>
                        </ul>
                        <form class="d-flex my-2 my-lg-0" action="logout.php">
                            <button
                                class="btn btn-primary bg-black my-2 my-sm-0"
                                type="submit"
                            >
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
             </nav>
        </header>
        <main>
            <div
                class="container col-5 border shadow rounded mt-5 p-5"
            >
                <form action="" method="POST" enctype="multipart/form-data">
                    <h1 class="text-center text-light">Edit Blog!</h1>
                    
                    <div class="mb-3 mt-3">    
                        <input
                            type="text"
                            class="form-control"
                            name="title"
                            id=""
                            aria-describedby="helpId"
                            placeholder="Title"
                            value="<?= $edit['title'] ?>"
                        />
                    </div>

                    <div class="mb-3">
                        <input
                            type="file"
                            class="form-control"
                            name="image"
                            id=""
                            placeholder=""
                            aria-describedby="fileHelpId"
                        />
                        <small class="text-white d-block">
                            Current file: <?= $edit['image'] ?>
                        </small>
                        <img src="uploads/<?= $edit['image'] ?>" width="120" class="mt-2 d-block">
                    </div>
                    
                    <div class="mb-3">
                        <textarea class="form-control" name="content" id="" rows="3" placeholder="content"><?= $edit['content'] ?>
                        </textarea>
                        
                    </div>
                    

                    <button
                        type="submit"
                        class="btn btn-primary bg-black"
                    >
                        Submit
                    </button>
                    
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

                <div class="move-text text-light">📝 Blog App by Harshvardhan Gupta 📝</div>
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
