
<?php

require_once "proteger.php";

if (($_SESSION["tipo"] ?? "") !== "Operador") {
    http_response_code(403);
    exit("Acesso não permitido.");
}

$nomeArquivo = basename($_GET["arquivo"] ?? "");

if (
    $nomeArquivo === "" ||
    !preg_match('/^planilha_[a-zA-Z0-9_]+\.csv$/', $nomeArquivo)
) {
    http_response_code(400);
    exit("Arquivo inválido.");
}

$caminho = __DIR__ . DIRECTORY_SEPARATOR . "csv_exportados" . DIRECTORY_SEPARATOR . $nomeArquivo;

if (!is_file($caminho)) {
    http_response_code(404);
    exit("Arquivo CSV não encontrado.");
}

header("Content-Type: text/csv; charset=UTF-8");
header('Content-Disposition: attachment; filename="' . $nomeArquivo . '"');
header("Content-Length: " . filesize($caminho));
header("Cache-Control: no-store, no-cache, must-revalidate");

readfile($caminho);
exit;
