<?php

header('Content-Type: application/json');

$APIkey = 'AIzaSyAaassyxFFmwrQ44aQOxOjEgmKxxWlJexg';
$unfiltered_cep = $_GET['cep'];

if ($unfiltered_cep == null){
    echo json_encode( ['erro' => 'Informe um CEP'] );
    exit;
}

$cep = preg_replace('/\D/', '', $unfiltered_cep);

if ((strlen($cep) != 8)) {
    echo json_encode(['erro' => 'CEP deve possuir 8 digitos']);
    exit;
}

$url = "https://viacep.com.br/ws/$cep/json/";
$response = @file_get_contents($url);
$data = json_decode($response, true);

$dadosMapa = '';

if (!empty($data['cep'])) {
    $dadosMapa = urlencode($data['cep']);
}

$map_url = "https://www.google.com/maps/embed/v1/place?key={$APIkey}&q={$dadosMapa}";

$data['mapa'] = $map_url;

if ($response == false){
    echo json_encode(['erro' => 'Erro ao consultar no ViaCep']);
    exit;
} else if ($data['erro'] == true){
    echo json_encode(['erro' => 'CEP é inválido']);
    exit;
}

echo json_encode($data);
