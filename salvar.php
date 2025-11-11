<html>
 <head>
 <title>Método Geral Comunicação API - GET e POST</title>
 </head>
 <body>
<?php
 include 'comunicacao.php';
 $nota = isset($_POST['nota']) ? (int) $_POST['nota'] : null;
$justificativa = isset($_POST['justificativa']) ? trim($_POST['justificativa']) : null;
$os = $_POST['id'];
$tenant = $_POST['tenant'];


if ($nota === null) {
    die("Nota não fornecida.");
}

try {
 //Cria um novo objeto da classe
 $Comunicacao = new Comunicacao;
 //Define os dados de cabeçalho da requisição
 $cabecalho = array(
 'Content-Type: application/json',
 'X-tenantId:'.$tenant
 );
 //Configura o conteúdo a ser enviado
 $conteudo = '{
 "ID":null,
 "Order":'.$os.',
 "Score":'.$nota.',
 "Reason":'.$justificativa.' 
 }';
 //Define a URL para consumo do serviço
 $url = '10.0.1.68/Domus/Rate/New';
 //Tipo de requisição: POST
 $tpRequisicao = 'POST';
 //Faz a chamada da função, passando os parâmetros
 $resposta = $Comunicacao->enviaConteudoParaAPI($cabecalho, $conteudo, $url, $tpRequisicao);
 //Exibe a resposta da API
 echo $resposta;
} catch (PDOException $e) {
    echo "Erro ao salvar a avaliação: " . $e->getMessage();
}
 ?>
 </body>
</html>

