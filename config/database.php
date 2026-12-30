<?php
class Database {
    public $src ='mysql:host=127.0.0.1;port=3308;dbname=veillehub;charset=utf8mb4';
    public function connect():PDO 
    {
        return new PDO($this->src,'root','root',[
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    }
}
?>