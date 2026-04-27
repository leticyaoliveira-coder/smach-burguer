<?php
session_start();

// ==========================
// PRODUTOS
// ==========================
$produtos = [
    "lanches" => [
        ["id"=>1,"nome"=>"X-Burger","preco"=>18.00,"img"=>"https://images.unsplash.com/photo-1550547660-d9450f859349"],
        ["id"=>2,"nome"=>"X-Salada","preco"=>16.00,"img"=>"https://images.unsplash.com/photo-1568901346375-23c9450c58cd"],
        ["id"=>3,"nome"=>"X-Bacon","preco"=>22.00,"img"=>"https://images.unsplash.com/photo-1606755962773-d324e0a13086"]
    ],
    "acompanhamentos" => [
        ["id"=>4,"nome"=>"Batata Frita","preco"=>10.00,"img"=>"https://images.unsplash.com/photo-1573080496219-bb080dd4f877"],
        ["id"=>5,"nome"=>"Onion Rings","preco"=>12.00,"img"=>"https://images.unsplash.com/photo-1639024471283-03518883512d"],
        ["id"=>6,"nome"=>"Nuggets","preco"=>13.00,"img"=>"https://images.unsplash.com/photo-1604908176997-125f25cc6f3d"]
    ],
    "refrigerantes" => [
        ["id"=>7,"nome"=>"Coca-Cola","preco"=>8.00,"img"=>"https://images.https://www.shutterstock.com/pt/search/coca-cola-lata"],
        ["id"=>8,"nome"=>"Guaraná","preco"=>7.00,"img"=>"https://images.unsplash.com/photo-1581636625402-29b2a704ef13"],
        ["id"=>9,"nome"=>"Fanta","preco"=>7.00,"img"=>"https://images.unsplash.com/photo-1629203432180-71e2fda1c8c4"]
    ]
];

// ==========================
// CARRINHO
// ==========================
if(!isset($_SESSION['carrinho'])){
    $_SESSION['carrinho'] = [];
}

// ADICIONAR
if(isset($_GET['add'])){
    $id = $_GET['add'];
    foreach($produtos as $cat){
        foreach($cat as $p){
            if($p['id'] == $id){
                $_SESSION['carrinho'][] = $p;
            }
        }
    }
}

// LIMPAR
if(isset($_GET['limpar'])){
    $_SESSION['carrinho'] = [];
}

// FINALIZAR
$mensagem = "";
if(isset($_GET['finalizar'])){
    $mensagem = "Pedido realizado com sucesso 💖";
    $_SESSION['carrinho'] = [];
}

// TOTAL
$total = 0;
foreach($_SESSION['carrinho'] as $item){
    $total += $item['preco'];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>SweetBite</title>

<style>

/* RESET */
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}

/* FUNDO */
body{
    background:linear-gradient(135deg,#ff9ecb,#ff6fa5);
    color:#fff;
}

/* HEADER */
header{
    background:#d63384;
    padding:25px;
    text-align:center;
}

/* LOGO */
.logo{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
}

.logo-icon{
    font-size:40px;
}

.logo-text h1{
    font-size:32px;
}

/* CONTAINER */
.container{
    width:95%;
    margin:auto;
}

/* SEÇÕES */
h2{
    margin:25px 0 10px;
}

/* CARDS */
.cards{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
}

.card{
    width:260px;
    background:#fff;
    color:#000;
    border-radius:15px;
    overflow:hidden;
}

.card img{
    width:100%;
    height:160px;
    object-fit:cover;
}

.card-content{
    padding:10px;
}

.btn{
    width:100%;
    padding:8px;
    background:#ff4d94;
    color:#fff;
    border:none;
    border-radius:8px;
}

/* BOTÃO CARRINHO */
.carrinho-btn{
    position:fixed;
    bottom:20px;
    right:20px;
    background:#fff;
    color:#ff4d94;
    padding:15px;
    border-radius:50px;
    text-decoration:none;
    font-weight:bold;
}

/* PAINEL CARRINHO */
.carrinho{
    background:#fff;
    color:#000;
    padding:15px;
    margin:20px;
    border-radius:10px;
}

</style>
</head>

<body>

<header>
    <div class="logo">
        <div class="logo-icon">🍩</div>
        <div class="logo-text">
            <h1>SweetBite</h1>
        </div>
    </div>
</header>

<div class="container">

<?php foreach($produtos as $nome=>$lista){ ?>
    <h2><?php echo ucfirst($nome); ?></h2>

    <div class="cards">
        <?php foreach($lista as $p){ ?>
            <div class="card">
                <img src="<?php echo $p['img']; ?>">
                <div class="card-content">
                    <h3><?php echo $p['nome']; ?></h3>
                    <p>R$ <?php echo number_format($p['preco'],2,",","."); ?></p>
                    <a href="?add=<?php echo $p['id']; ?>">
                        <button class="btn">Comprar</button>
                    </a>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>

</div>

<!-- CARRINHO -->
<div class="carrinho">
    <h2>🛒 Carrinho</h2>

    <?php if(!empty($_SESSION['carrinho'])){ ?>
        <?php foreach($_SESSION['carrinho'] as $item){ ?>
            <p><?php echo $item['nome']; ?> - R$ <?php echo number_format($item['preco'],2,",","."); ?></p>
        <?php } ?>

        <h3>Total: R$ <?php echo number_format($total,2,",","."); ?></h3>

        <a href="?finalizar=1"><button class="btn">Finalizar</button></a>
        <a href="?limpar=1"><button class="btn">Limpar</button></a>

    <?php } else { ?>
        <p>Carrinho vazio</p>
    <?php } ?>

    <?php if($mensagem){ ?>
        <h3><?php echo $mensagem; ?></h3>
    <?php } ?>

</div>

</body>
</html>