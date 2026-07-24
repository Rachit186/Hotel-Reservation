<?php
class Login extends handler{
    protected function get($uid,$pass){
        $stmt=$this->tosql()->prepare('select password from user where uid=?;');
        if (!$stmt->execute(array($uid))){
            $stmt=null;
            header("location: index.php?error=loginStmtError");
            exit();
        }
        if ($stmt->rowCount()==0){
            $stmt=null;
            return "usernotFound";
        }

        $hashedpwd=$stmt->fetchAll(PDO::FETCH_ASSOC);
        $checkpwd=password_verify($pass,$hashedpwd[0]["password"]);
        
        if ($checkpwd==false){
            $stmt=null;
            return "wrongPasswordError";
        }elseif($checkpwd==true){
            $stmt=$this->tosql()->prepare('select * from user where uid=?');
            if (!$stmt->execute(array($uid))){
                $stmt=null;
                header("location: index.php?error=checkpwdStmtError");
                exit();
            }
            if ($stmt->rowCount()==0){
                $stmt=null;
                return "usernotfound";
            }
            $loggeduser=$stmt->fetchAll(PDO::FETCH_ASSOC);
            session_start();
            $_SESSION["uid"]=$loggeduser[0]["uid"];
            $stmt=null;
        }
        return "";
    }
}
?>