<?php
class updateContr extends update{
    private $uid;
    private $in;
    private $out;
    private $pre;
    private $gar;
    private $poo;
    private $gpo;
    private $pgv;
    private $bpv;
    private $lux;
    private $net;
    private $adult;
    private $promo;
    public function __construct($uid,$in,$out,$pre,$gar,$poo,$gpo,$pgv,$bpv,$lux,$net,$adult,$promo){
        $this->uid = $uid;
        $this->in = $in;
        $this->out = $out;
        $this->pre = $pre;
        $this->gar = $gar;
        $this->poo = $poo;
        $this->gpo = $gpo;
        $this->pgv = $pgv;
        $this->bpv = $bpv;
        $this->lux = $lux;
        $this->net = $net;
        $this->adult = $adult;
        $this->promo = $promo;
        
    }

    public function updateuser(){
        if ($this->emptyin()==false){
            header("location: index.php?error=emptyInputError");
            exit();
        }
        if ($this->check($this->pre, $this->gar, $this->poo, $this->gpo,$this->pgv,$this->bpv,$this->lux)==false){
            header("location: index.php?error=roomcount");
            exit();
        }
        $this->set($this->uid,$this->in,$this->out,$this->pre,$this->gar,$this->poo,$this->gpo,$this->pgv,$this->bpv,$this->lux,$this->net,$this->adult,$this->promo);
    }
    private function emptyin(){
        $result = false;
        if (empty($this->in) || empty($this->out)){
            $result = false;
        } else {
            $result = true;
        }
        return $result;
    }

}
?>