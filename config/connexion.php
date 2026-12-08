<?php
class Database {

   private ?string $serveurName;
   private ?string $dbName;
   private ?string $username;
   private ?string $password;

   public function __construct()
   {
     $this->serveurName = "localhost";
     $this->dbName = "magasin";
     $this->username = "root";
     $this->password = "";
   }

   public function getConnection(){
     try {
        $conn = new PDO("mysql:host={$this->serveurName};dbname={$this->dbName};charset-utf8mb4", $this->username, $this->password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
     } catch (\Throwable $th) {
        echo 'connexion rompue' . $th->getMessage();
     }
   }
}
?>
