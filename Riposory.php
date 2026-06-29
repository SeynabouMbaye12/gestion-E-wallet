<?php

$wallets=[
    0=>['client'=>'Baila Wane','telephone'=>'771001010','code'=>1234,'solde'=>0],
    1=>['client'=>'Hawa Baila Wane','telephone'=>'782345678','code'=>0000,'solde'=>100000]


];

$transactions=[
    0=>['montant'=>1000,'indexClient'=>0],
    1=>['montant'=>-5000,'indexClient'=>0],

];

function afficherWallet(array $wallets):void{
      
        for($index=0;$index<count($wallets);$index++){
           echo "Titulaire:". $wallets[$index]['client']."\n";
           echo "Telephone:". $wallets[$index]['telephone']."\n";
        }
        

}

function afficherTransaction(array $transactions ,array $wallets):void{
        
        foreach ($transactions as $index => $transaction) {
            echo "Montant : {$transaction['montant']}\n";
                $indexClient=$transaction['indexClient'];
                $client=$wallets[$indexClient];
            echo "Titulaire : {$client['client']}\n";

        }
}


function ajouterWallet(array $newWallet){
         global $wallets;
    $wallets[]=$newWallet;
    
}


?>