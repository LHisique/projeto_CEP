<?php

include ("classes/apiCEP.php");
$pagina = file_get_contents("html/index.html");

if (isset($_REQUEST['cep'])) {
    $cep = $_REQUEST['cep'];
    
    $viaCep = new apiCEP($cep);
    $resultadoJSON = $viaCep->consultarCep();
    $dados = json_decode($resultadoJSON, true);
    
    $dadosHTML = "";

    if (!empty($dados) && !isset($dados['erro'])) {
        $dadosHTML .= "<div style='margin-top: 1.5rem; padding: 1rem; background: #222; border-radius: 12px; border: 1px solid #333;'>";
        $dadosHTML .= "<p style='color: #f0f0f0; margin-bottom: 0.5rem; font-size: 0.9rem;'><strong>Logradouro:</strong> " . htmlspecialchars($dados['logradouro'] ?? 'N/A') . "</p>";
        $dadosHTML .= "<p style='color: #f0f0f0; margin-bottom: 0.5rem; font-size: 0.9rem;'><strong>Bairro:</strong> " . htmlspecialchars($dados['bairro'] ?? 'N/A') . "</p>";
        $dadosHTML .= "<p style='color: #f0f0f0; margin-bottom: 0.5rem; font-size: 0.9rem;'><strong>Cidade:</strong> " . htmlspecialchars($dados['localidade'] ?? 'N/A') . " - " . htmlspecialchars($dados['uf'] ?? 'N/A') . "</p>";
        $dadosHTML .= "<p style='color: #f0f0f0; margin-bottom: 0; font-size: 0.9rem;'><strong>CEP:</strong> " . htmlspecialchars($dados['cep'] ?? 'N/A') . "</p>";
        $dadosHTML .= "</div>";
    } else {
        $dadosHTML = "<div style='margin-top: 1.5rem; padding: 1rem; background: #321; border-radius: 12px; border: 1px solid #522; color: #f88;'><p style='text-align:center; font-size: 0.9rem;'>CEP não encontrado.</p></div>";
    }

    $pagina = str_replace("<div>#resultado</div>", $dadosHTML, $pagina);
} else {
    $pagina = str_replace("<div>#resultado</div>", "", $pagina);
}

echo $pagina;
?>