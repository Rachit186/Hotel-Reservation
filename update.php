<?php
class update extends handler{
    protected function set($uid,$in,$out,$pre,$gar,$poo,$gpo,$pgv,$bpv,$lux,$net,$adult,$promo){
        $stmt=$this->tosql()->prepare('insert into new(uid,checkin,checkout,pre,gar,poo,gpo,pgv,bpv,lux,net,adult,promo) values (?,?,?,?,?,?,?,?,?,?,?,?,?);');
        if (!$stmt->execute(array($uid,$in,$out,$pre,$gar,$poo,$gpo,$pgv,$bpv,$lux,$net,$adult,$promo))){
            $stmt=null;
            header("location: home.php?error=updatestmtError");
            exit();
        }
        $stmt=null;
    }
    protected function check($pre,$gar,$poo,$gpo,$pgv,$bpv,$lux) {
        $sql = 'select sum(pre) as pre ,sum(gar) as gar,sum(poo) as poo,sum(gpo) as gpo,sum(pgv) as pgv,sum(bpv) as bpv,sum(lux) as lux from new';
        $stmt = $this->tosql()->prepare($sql);
        $result = false;
        $isSuccessful = $stmt->execute();
        if ($isSuccessful == false) {
            $stmt = null;
            $result=false;
            header("Location: home.php?error=checkUserError");
            exit();
        } else {
            $counts = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $booked = $counts[0];

            if (($booked["pre"] + $pre) > 10 || 
                ($booked["gar"] + $gar) > 10 || 
                ($booked["poo"] + $poo) > 10 || 
                ($booked["gpo"] + $gpo) > 10 ||
                ($booked["pgv"] + $pgv) > 10 ||
                ($booked["bpv"] + $bpv) > 10 ||
                ($booked["lux"] + $lux) > 10 ){
                $result=false;
            }else{
                $result=true;
            }
        }
        return $result;
    }
}
?>