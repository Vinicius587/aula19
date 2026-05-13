<?php

if (!isset($_SESSION['favoritos'])) {
    $_SESSION['favoritos'] = [];
}

require_once "functions.php";

$produtos = getProdutos();
$busca = $_GET['busca'] ?? "";
$cat = $_GET['cat'] ?? "Todos";
$ordem = $_GET['ordem'] ?? "padrao";
$somenteFavoritos = isset($_GET['somente_favoritos']);

$produtosFiltrados = ordenarProdutosNativo($produtos, $ordem);
$produtosFiltrados = FiltrarEOrdernar($produtos, $busca, $cat, $somenteFavoritos);



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Pro</title>
    <link rel="stylesheet" href="bootstrap.min.css">

    <style>
        .card-esgotado {
            opacity: 0.6;
            filter: grayscale(1);
        }
        .badge-promo {
            position: absolute;
            top: 10px;
            right: 10px;
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark md-4">
        <div class="container">
            <span class="navbar-brand">Loja SENAI Tech v1.0</span>
        </div>
    </nav>

    <div class="container">
        <form method="get" class="row g-3 md-5 p-3 bg-white rounded shadow-sm">
            <div class="col-md-3">
                <input type="text" name="busca" class="form-control" placeholder="Buscar produto..." value="<?= $busca ?>">
            </div>

            <div class="col-md-2">
                <select name="cat" class="form-control">
                    <option value="Todos" selected>Todas as Categorias</option>
                    <option value="Hardware" <?= $cat == "Hardware" ? 'selected' : ''?>>Hardware</option>
                    <option value="Perifericos" <?= $cat == "Perifericos" ? 'selected' : ''?>>Periféricos</option>
                    <option value="Monitores"  <?= $cat == "Monitores" ? 'selected' : ''?>>Monitores</option>
                </select>
            </div>

            <div class="col-md-2">
                <select name="ordem" class="form-control">
                    <option value="padrao">Ordenar por...</option>
                    <option value="crescente" <?= $ordem == 'crescente' ? 'selected' : ''?>>Menor Preço</option>
                    <option value="decrescente" <?= $ordem == 'decrescente' ? 'selected' : ''?>>Maior Preço</option>
                </select>
    </div>

            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100">Aplicar</button>
            </div>
        </form>


        <div class="row g-4">
            <?php 
                foreach ($produtosFiltrados as $p):
                    $precoFinal = calcularDesconto($p['preco'], $p['categoria']);
                    $estaEsgotado = $p['estoque'] <= 0;
                    $isFavorito = in_array($p['sku'], $_SESSION['favoritos']);
                    
            ?>
            <div class="col-md-4 col-lg-3">
                <div class="card h-100 shadow-sm <?= $estaEsgotado ? 'card-esgotado' : ''?>">
                    <?php if ($p['categoria'] == 'Perifericos'): ?>
                        <span class="badge bg-danger badge-promo">10% OFF</span>
                    <?php endif; ?>

                    <div class="card-body">
                        <small class="text-muted"><?= $p['categoria'] ?></small>
                        <h5 class="card-title"><?= $p['nome'] ?></h5>
                        <p class="card-text text-success fw-bold">
                            R$ <?= number_format($precoFinal, 2, ',', '.') ?>
                        </p>
                        <p class="small">Estoque: <?= $p['estoque'] ?></p>
                    </div>
                    <div class="card h-100 <?= $isFavorito ? 'border-warning' : '' ?>"> 
                    <div class="card-footer"> 
                    <?php if (!$isFavorito): ?> 
                    <a href="index.php?sku=<?= $p['sku'] ?>&acao=add" 
                     class="btn btn-outline-warning w-100">⭐ Favoritar</a> 
                     <?php else: ?> 
                       <a href="index.php?sku=<?= $p['sku'] ?>&acao=remove" 
                     class="btn btn-warning w-100">🌟 Remover</a> 
                      <?php endif; ?> 
                      </div> 
                     </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                        <button class="btn <?= $estaEsgotado ? 'btn-secondary' : 'btn-success'?> w-100 btn-add" data-nome="<?= $p['nome'] ?>" <?= $estaEsgotado ? 'disabled' : ''?>>
                            <?= $estaEsgotado ? 'Esgotado' : 'Comprar'?>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <nav class="navbar navbar-dark bg-dark md-4 ">
        <div class="container justify-content-center">
            <span class="navbar-brand mx-auto">⭐ Meus Favoritos</span>
        </div>
       </nav>

       <?php if (empty($_SESSION['favoritos'])): ?>
        <div class="alert alert-warning text-center mt-3">
            Sua lista de desejos está vazia.
        </div>
        <?php endif; ?>

            <?php foreach ($produtos as $p):
            if (in_array($p['sku'], $_SESSION['favoritos'])):
                $isFavorito = in_array($p['sku'], $_SESSION['favoritos']);
                $precoFinal = calcularDesconto($p['preco'], $p['categoria']);
                ?>
             
            <div class="col-md-4 col-lg-3">
                <div class="card h-100 shadow-sm">
                <?php if ($p['categoria'] == 'Perifericos'): ?>
                        <span class="badge bg-danger badge-promo">10% OFF</span>
                    <?php endif; ?>
                <div class="card-body">
                        <small class="text-muted"><?= $p['categoria'] ?></small>
                        <h5 class="card-title"><?= $p['nome'] ?></h5>
                        <p class="card-text text-success fw-bold">
                            R$ <?= number_format($precoFinal, 2, ',', '.') ?>
                        </p>
                        <p class="small">Estoque: <?= $p['estoque'] ?></p>
                        <div class="card <?= $isFavorito ? 'border-warning' : '' ?>"> 
                    <div class="card-footer"> 
                    <?php if (!$isFavorito): ?> 
                    <a href="index.php?sku=<?= $p['sku'] ?>&acao=add" 
                     class="btn btn-outline-warning w-100">⭐ Favoritar</a> 
                     <?php else: ?> 
                       <a href="index.php?sku=<?= $p['sku'] ?>&acao=remove" 
                     class="btn btn-warning w-100">🌟 Remover</a> 
                      <?php endif; ?> 
                      </div> 
                     </div>
                        <div class="card-footer bg-transparent border-0 pb-3">
                        <button class="btn <?= $estaEsgotado ? 'btn-secondary' : 'btn-success'?> w-100 btn-add" data-nome="<?= $p['nome'] ?>" <?= $estaEsgotado ? 'disabled' : ''?>>
                            <?= $estaEsgotado ? 'Esgotado' : 'Comprar'?>
                        </button>
                    </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            <?php endforeach; ?>

            <?php if (empty($produtosFiltrados)): ?>
                <span class="alert alert-warning text-center bg-warning">
                    Nenhum produto encontrado.
            </span>
            <?php endif; ?>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>