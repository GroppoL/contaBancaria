<?php 
session_start();
class contaBancaria{
    private $saldo;
    public function __construct(){
        //Verifica se tem saldo, caso tenha insere o saldo atual senão mostra 0
        $this -> saldo = isset($_SESSION['saldo'])?$_SESSION['saldo']:0;
    }

    //Inserir informação na variavel saldo  (SET)
    public function setSaldo($saldo){
        $this -> saldo = $saldo;
        //Atualizar o saldo na sessão
        $_SESSION['saldo'] = $this->saldo;
    }
    
    //Método para obter o saldo
    public function getSaldo(){
        return $this -> saldo;
    }

    public function depositar($quantia){
        //Verificar se o valor é maior que zero
        if($quantia > 0){
            $saldoNovo = $this -> saldo + $quantia;
            $this -> setSaldo($saldoNovo);
        }
    }

    public function sacar($quantia){
        if($quantia > 0 && $quantia <= $this -> getsaldo()){
            $this -> setSaldo($this -> getSaldo() - $quantia);
        }else{
            echo "Saldo insuficiente para saque. <br>";
        }
    }
}
?>