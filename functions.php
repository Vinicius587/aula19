<?php
session_start();
if (!isset($_SESSION['favoritos'])) {
    $_SESSION['favoritos'] = [];
}
// Sitema De Favortios

$sku = $_GET['sku'] ?? null;
$acao = $_GET['acao'] ?? 'add';

if ($sku) {
    if ($acao === 'add' && !in_array($sku, $_SESSION['favoritos'])) {
        $_SESSION['favoritos'][] = $sku;
    }
    elseif ($acao === 'remove') {
        $posicao = array_search($sku, $_SESSION['favoritos']);
        if ($posicao !== false) {
            unset($_SESSION['favoritos'][$posicao]);
        }
    }

    header("Location: index.php"); // volta para a vitrine
    exit;
}


// Carrega dados JSON e converte em array associativo
function getProdutos() {
    $json = file_get_contents("produtos.json");
    return json_decode($json, true);
}


// Lógica de Desconto (Regra de Negócio)
function calcularDesconto($preco, $categoria) {
    if ($categoria == "Periféricos") {
        return $preco * 0.90; // 10% de desconto
    }
    return $preco;
}

// Motor de Filtros e Busca
function FiltrarEOrdernar($produtos, $busca, $categoria, $somenteFavoritos) {
    $resultado = [];


    foreach ($produtos as $p) {
        $matchBusca = ($busca == "" || stripos($p['nome'], $busca) !== false);
        $matchCat = ($categoria == "Todos" || $p['categoria'] ==$categoria);
        $matchFavorito = !$somenteFavoritos || in_array($p['sku'], $_SESSION['favoritos']);

        if ($matchBusca && $matchCat && $matchFavorito) {
            $resultado[] = $p;
        }

    }

   /* if ($ordem !== "padrao") {
        $n = count($resultado);

        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                $condicao = ($ordem == "crescente") 
                ? ($resultado[$j]['preco'] > $resultado[$j+1]['preco']) 
                : ($resultado[$j]['preco'] < $resultado[$j+1]['preco']);

                if ($condicao) {
                    $aux = $resultado[$j];
                    $resultado[$j] = $resultado[$j+1];
                    $resultado[$j+1] = $aux;
                }
            }
        }
    } */
    return $resultado;
}

// Novo filtro de ordem usando usort
function ordenarProdutosNativo(&$lista, $ordem) {
    if ($ordem == "padrao") return;

    usort($lista, function ($a, $b) use ($ordem) {
        if ($ordem == "crescente") {
            return $a['preco'] <=> $b['preco']; // Operador Spaceship
        } else {
            return $b['preco'] <=> $a['preco'];
        }
    });
}

