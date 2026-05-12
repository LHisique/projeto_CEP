<?php

class apiCEP
{
    private $host;
    private $cep;
    private $formato;

    function __construct($cep, $host="https://viacep.com.br/ws/", $formato="json"){
        $this->host = $host;
        $this->cep = $cep;
        $this->formato = $formato;
    }
    
    public function consultarCep(){
        $endWeb = $this->host.$this->cep."/".$this->formato;

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => 1,
            CURLOPT_URL => $endWeb,
        ]);
        return curl_exec($curl);
    }
}