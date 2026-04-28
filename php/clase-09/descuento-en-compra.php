<?php
$compra = $argv[1];
if($compra >= 100){
    $descuento = $compra * 0.10;
    $total = $compra - $descuento;
    echo "Aplica descuento: " . $total; 
}else{
    echo "No aplica descuento: " . $compra;
}
