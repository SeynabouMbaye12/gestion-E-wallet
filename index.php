<?php
   
function afficherMenu() : void {
        echo "\n   Menu Distributeur   \n";
        echo "1.créer wallet\n"; 
        echo "2.faire depots\n"; 
        echo "3.faire retrait\n"; 
        echo "4.Lister les Transactions\n"; 
        echo "0.Quitter\n";
    }
    $choix = -2; 
do{
     afficherMenu();
   $choix = readline("faites votre choix: ");
   
}while($choix!=0);
?>

