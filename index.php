<?php
include 'config.php';

$usuario_edit = [
    'id' => '',
    'nome' => '',
    'email' => '',
    'senha' => ''
];

$modo_edicao = false;

if (inset($_GET'editar')){
    $id = $_GET['editar'];
    $stmt = $pdo->prepare("SELECT * FROM CONTA_TAB WHERE id = :id");
    $stmt->execute(['id' => $id]);

    $dados = $stmt->fetch(PDO::FETCH_ASSOC);
    if (dados) {
        $usuario_edit = $dados;
        $modo_edicao = True;
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Usuários - Fullstack PHP</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; margin: 0; padding: 20px; display: flex; flex-direction: column; align-items: center; }
        .container { background: white; padding: 25px; border-radius: 12px; width: 100%; max-width: 500px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h1 { color: #1a73e8; text-align: center; margin-top: 0; }
        form { display: flex; flex-direction: column; gap: 10px; margin-bottom: 20px; }
        input { padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 16px; }
        button { padding: 12px; background: #1a73e8; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
        button:hover { background: #1557b0; }
        .user-card { background: #fff; border: 1px solid #eee; padding: 15px; border-radius: 8px; margin-top: 10px; display: flex; justify-content: space-between; align-items: center; }
        .user-info { display: flex; flex-direction: column; }
        .actions button { padding: 6px 12px; font-size: 12px; margin-left: 5px; }
        .btn-delete { background: #d93025; }
        .btn-delete:hover { background: #a51d16; }
        .status { text-align: center; font-size: 14px; margin-bottom: 10px; color: #666; }
    </style>
</head>
<body>
