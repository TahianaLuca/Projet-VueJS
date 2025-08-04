<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods:GET,POST,PUT,DELETE,OPTIONS");
header("Access-Control-Allow-Headers:Content-Type,Access-Control-Allow-Headers,Authorization,X-Requested-With");
header("Content-Type: application/json;charset=UTF-8");

    class Database{
        private static $dbHost = "localhost";
        private static $dbUser = "root";
        private static $dbPwd = "";
        private static $dbName = "produit";
        private static $connexion = null;

        public static function connect(){
            try{
                self::$connexion = new PDO("mysql:host=". self::$dbHost.";dbname=".self::$dbName, self::$dbUser, self::$dbPwd);
            }catch(PDOException $e){
                die($e->getMessage());
            }
            return self::$connexion;
        }

        public static function disconnect(){
            return self::$connexion = null;
        }

    }
    class requette 
    {
        
            private $conn;
            function __construct()
            {
                $this->conn = Database::connect();
            }
           
            

            function afficher($im,$option)
            {
                if ($im== '' || $im== null || $option == '' || $option== null)
                {
                    $stmt = $this->conn->query("SELECT * FROM produits");
                    return json_encode($stmt->fetchAll());
                }
                else{
                    $stm = $this->conn->prepare("SELECT * FROM produits WHERE LOWER($option) like LOWER('%$im%') ");
                    $stm->execute();
                    return json_encode($stm->fetchAll());

                }
                
                
            }
            function ajouter($num,$design,$quantite,$prix)
            {
                try{
                    $stmt= $this->conn->prepare("INSERT INTO produits (numeroproduit,design,quantite,prix) VALUES(?,?,?,?)");
                    $stmt->execute([$num,$design,$quantite,$prix]);
                    echo json_encode(['succes'=> true]);

                }
                catch(Exception $xe)
                {
                   echo json_encode(['succes' => false,'message' => $xe->getMessage()]);
                }
                  

            }
            
            function modifier($num,$design,$quantite,$prix)
            {
                try{
                    
                    $stmt = $this->conn->prepare("UPDATE produits SET design=?,quantite=?,prix=? WHERE numeroproduit=?");
                    $stmt->execute([$design,$quantite,$prix,$num]);
                    echo json_encode(['succes'=> true]);
                }
                catch(Exception $xe)
                {
                    echo json_encode(['succes' => false,'message' => $xe->getMessage()]);

                }
                
            }
            function supprimer($num)
            {
                $stmt = $this->conn->prepare("DELETE FROM produits WHERE numeroproduit=?");
                $stmt->execute([$num]);
            }
            function autoincrement()
            {
                $A = 'P';
                $stm = $this->conn->query('select numeroproduit from produits ORDER BY numeroproduit DESC LIMIT 1');
                $res = $stm->fetchAll(PDO::FETCH_ASSOC);
                $resultat = "";
                foreach ($res as $r)
                {
                    $resultat = $r['numeroproduit'];

                }
                for($i=0;$i<10000;$i++)
                {
                   if($resultat=="P00"+strval(($i)))
                   {
                    return "P00"+strval($i+1);
                   }
                    
                }
                
            }
            function bilan()
            {
                $stm = $this->conn->prepare("SELECT prix,quantite from produits ");
                $stm->execute();
                return  json_encode($stm->fetchAll(PDO::FETCH_ASSOC));
                
            }
            function Valider($email,$password)
            {
                
                $stm = $this->conn->prepare("SELECT id ,email,password from users WHERE email= ?");
                $stm->execute([$email]);
                $user = $stm->fetchAll(PDO::FETCH_ASSOC);
                foreach ($user as $d)
                {
                    if($user && $password == $d['password'])
                    {
                        echo json_encode(['succes' => true]);
                    }
                    else{
                        echo json_encode(['succes' => false]);
    
                    }

                }
               
            } 
            function AjouterUser($nom,$prenom,$email,$password)
            {
                try
                {
                    $req = $this->conn->prepare("INSERT INTO users (name,firstname,email,password) VALUES(?,?,?,?)");
                    $req->execute([$nom,$prenom,$email,$password]);
                    echo json_encode(['succes' => true]);
                }
                catch(Exception $e)
                {
                    echo json_encode(['succes' => false]);
                }
               
            }
    }

    $Action = new requette();
    $verifier = false;
    
    $method = $_SERVER['REQUEST_METHOD'];
    
            if ($_GET['action']== 'lister')
            {
                echo $Action->afficher($_GET['search'],$_GET['option']);
            }
    
            if ($_GET['action']== 'ajouter')
            {
               $Action->ajouter($_GET['numprod'],$_GET['design'],$_GET['quantite'],$_GET['prix']);
                
            }
            if ($_GET['action']== 'modifier')
            {
                $Action->modifier($_GET['numprod2'],$_GET['design2'],$_GET['quantite2'],$_GET['prix2']);
            }
            if ($_GET['action']== 'supprime')
            {
               $Action->supprimer($_GET['suppGET']);
            }
            if ($_GET['action']== 'bilan')
            {
              echo $Action->bilan();
            }
            if ($_GET['action']== 'valider')
            {
              $Action->Valider($_GET['gmail'],$_GET['password']);
            }
            if ($_GET['action'] == 'userajout')
            {
                $Action->AjouterUser($_GET['name'],$_GET['firstname'],$_GET['gmail'],$_GET['password']);
            }

            

                

            
    

?>