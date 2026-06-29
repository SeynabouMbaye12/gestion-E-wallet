<?php


function validerSolde(int $solde){

        if($solde < 0){
            return  "invalide";
        }
         return "valide";
    }

    
?>