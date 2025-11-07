<?php
include 'contaBancaria.php';
class contaPoupanca extends contaBancaria{
    private $taxaDeJuros;

    public function __construct($taxaDeJuros=0.0005){
        parent::__construct();
        $this -> taxaDeJuros = $taxaDeJuros;
    }
    
    public function aplicarJuros(){
        $juros = round($this -> getSaldo()* $this -> taxaDeJuros,2);
        $this -> depositar($juros);
        echo "Juros de $juros reais aplicados.<br>";
    }
}
?>