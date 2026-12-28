<?php
$nomeSistema = "OficinaOS";
$descricao = "Ordens de serviço com diagnóstico assistido para oficina de motos";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $nomeSistema; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5 text-center">
        <h1 class="fw-bold"><?php echo $nomeSistema; ?></h1>
        <p class="lead text-muted"><?php echo $descricao; ?></p>
        <div class="row g-3 mt-4">
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Clientes e Motos</h5>
                        <p class="card-text">Cadastro de clientes e do histórico de cada moto.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Ordens de Serviço</h5>
                        <p class="card-text">Abertura de OS com sintomas, status e orçamento.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Diagnóstico Assistido</h5>
                        <p class="card-text">Sugestão de checagem baseada na experiência de oficina.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>