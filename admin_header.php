<?php
    // Pega o nome do arquivo atual (ex: ADMListarCadastrado.php)
    $currentPage = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="stylesheet" href="assets/admin_style.css"> 

</head>
<body>

    <nav class="admin-sidebar">
        <div class="sidebar-header">
            <h3>Admin RH</h3>
        </div>
        <ul class="list-unstyled components">
            
            <li class="<?php echo ($currentPage == 'ADMListarCadastrado.php' || $currentPage == 'ADMVisualizarCadastro.php') ? 'active' : ''; ?>">
                <a href="ADMListarCadastrado.php">
                    <i class="bi bi-people-fill"></i>
                    <span>Usuários</span>
                </a>
            </li>

        </ul>
    </nav>

    <div class="admin-main-content">
        
        <header class="admin-top-header">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                
                <h4 class="mb-0" id="page-title-header">
                    </h4>
                
            </div>
        </header>
        
        <main class="admin-page-content">