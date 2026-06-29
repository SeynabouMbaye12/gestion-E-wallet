<?php
switch ($choix) {
    case '1':
        echo "seynabou";
        break;
    
    default:
        # code...
        break;
}


function saisirWallet():array{
    $wallet=['client'=>'','telephone'=>'','code'=>0,'solde'=>0];
    $wallet['client'] =readline("Veuillez saisir un client :");
    $wallet['telephone'] =readline("Veuillez saisir un telephone :");
    $wallet['code'] = (int)readline("Veuillez saisir un code :");
    $wallet['solde']= (int)readline("veuillez saisir un solde");
    return $wallet ;
}

function saisirTransaction(){
}

$newWallet=saisirWallet();
?>