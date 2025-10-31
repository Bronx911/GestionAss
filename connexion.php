<?php
   
        try{
                    $PDO=new
                    PDO("mysql:host=localhost;dbname=gestion_souscripteur","root","");

            }   catch(Exception $e) {
                echo $e->getMessage();
            }
     
?>
