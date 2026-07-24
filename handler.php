<?php
class handler {
    public function tosql() {
        try {
            $user = 'root';
            $passwd = 'passwd';
            $host = '127.0.0.1';
            $dbname = 'data';

            $dbh = new PDO(
                "mysql:host=$host;dbname=$dbname",$user,$passwd,
            );

            return $dbh;
        } catch (PDOException $e) {
            print 'Error!: ' . $e->getMessage() . '<br/>';
            die();
        }
    }
}
?>