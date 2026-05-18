<?php 
    include 'db.php';
    if(!isset($_SESSION['id'])){
        header('Location:login.php');
    }

    if(isset($_GET['id'])){
        $id=$_GET['id'];
        $user_id=$_SESSION['id'];

        $sql=$conn->prepare('select image from blog where id=? and user_id=?');
        $sql->bind_param('ii',$id,$user_id);
        $sql->execute();
        $deleteimage=$sql->get_result()->fetch_assoc();

        if($deleteimage){
            $img=$deleteimage['image'];
            if(file_exists("uploads/$img")){
                unlink("uploads/$img");
            }
        }

        $sql=$conn->prepare('delete from blog where id=? and user_id=?');
        $sql->bind_param('ii',$id,$user_id);
        if($sql->execute()){
            header('Location:dashboard.php');
        }
    }
?>