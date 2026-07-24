<?php
class LoginContr extends Login{
    private $uid;
    private $pass;
    public function __construct($uid,$pass){
        $this->uid=$uid;
        $this->pass=$pass;   
    }
    public function loginUser(){
        if ($this->emptyin()==false){
            return "All fields aren't filled!!";
        }
        return $this->get($this->uid,$this->pass);
    }
    
    private function emptyin(){
        $result=null;

        if (empty($this->uid) || empty($this->pass)){
            
            $result=false;
        }else{
            $result=true;
        }
        return $result;
    }
}
?>