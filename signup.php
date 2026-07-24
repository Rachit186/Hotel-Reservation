<?php
class signup extends handler{
    protected function set($uid, $pass){
        $stmt=$this->tosql()->prepare('insert into user (uid,password) values(?,?);');
        $hashed=password_hash($pass,PASSWORD_DEFAULT);
        if (!$stmt->execute(array($uid,$hashed))){
            $stmt=null;
            header("location: index.php?error=insertUserError");
            exit();
        }
        $stmt=null;
    }
    protected function check($uid){
        $stmt=$this->tosql()->prepare('select uid from user where uid=?');
        if (!$stmt->execute(array($uid))){
            $stmt=null;
            header("location: index.php?error=checkUserError");
            exit();
        }
        $resultcheck=null ;
        if ($stmt->rowcount()>0){
            $resultcheck=false;
        }else{
            $resultcheck=true;
        }
        return $resultcheck;

    }
}
?>

