<?php
class signupContr extends signup{
    private $uid;
    private $pass;
    private $confirm;
    public function __construct($uid,$pass,$confirm)
    {
        $this->uid=$uid;
        $this->pass=$pass;
        $this->confirm=$confirm;
    }

    public function signupUser(){
        if ($this->emptyin()==false){
            return "All fields aren't filled!!";
        }
        if ($this->invaliduid()==false){
            return "Invalid username!!";
        }
        if ($this->pwdmatch()==false){
            return "Passwords do not match!!";
        }
        if ($this->uidTaken()==false){
            return "Username already taken !!";
        }
        $this->set($this->uid, $this->pass);
        return "";
    }
    private function emptyin(){
        $result = false;
        if (empty($this->uid) || empty($this->pass) || empty($this->confirm)){
            $result = false;
        } else {
            $result = true;
        }
        return $result;
    }

    private function invaliduid(){
        $result = false;
        if (preg_match('/^[a-zA-Z0-9]+$/', $this->uid)) {
            $result = true;
        } else {
            $result = false;
        }
        return $result;
    }

    private function pwdmatch(){
        $result = false;
        if ($this->pass !== $this->confirm) {
            $result = false;
        } else {
            $result = true;
        }
        return $result;
    }

    private function uidTaken(){
        $result = false;
        if (!$this->check($this->uid)) {
            $result = false;
        } else {
            $result = true;
        }
        return $result;
    }
}
?>