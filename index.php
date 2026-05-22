<?php
session_start();

/*
=====================================================
🎮 INDIEFORGE WORKSPACE
Sistema Gamer de Produção de Jogos
PHP + MYSQL + LAMP
=====================================================
*/

/* =====================================================
   LOGIN
===================================================== */

$usuario_correto = "Game Studio";
$senha_correta = "2026.01";

if (isset($_POST['login'])) {

    if (
        $_POST['user'] === $usuario_correto &&
        $_POST['password'] === $senha_correta
    ) {

        $_SESSION['logado'] = true;
        $_SESSION['usuario'] = $_POST['user'];

    } else {

        $erro = "Usuário ou senha incorretos!";
    }
}

/* =====================================================
   LOGOUT
===================================================== */

if (isset($_GET['logout'])) {

    session_destroy();
    header("Location: index.php");
    exit();
}

/* =====================================================
   TELA LOGIN
===================================================== */

if (!isset($_SESSION['logado'])) {
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">
<title>IndieForge Workspace</title>

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Rajdhani:wght@400;600&display=swap" rel="stylesheet">

<style>

:root{

    --pink-main:#ff5c8a;
    --pink-soft:#f06292;

    --purple-main:#9c5de5;
    --purple-dark:#6a4c93;

    --blue-main:#3a86ff;
    --blue-dark:#00509d;

    --background:#0d1117;
    --card-bg:#161b22;

    --text-main:#f1f5f9;
    --text-soft:#94a3b8;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{

    background:
    linear-gradient(
        135deg,
        #0d1117,
        #111827,
        #161b22
    );

    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    font-family:'Rajdhani', sans-serif;

    overflow:hidden;
}

/* FUNDO ANIMADO */

body::before{

    content:"";

    position:absolute;

    width:200%;
    height:200%;

    background:
    linear-gradient(
        45deg,
        rgba(255,92,138,0.08),
        rgba(156,93,229,0.08),
        rgba(58,134,255,0.08)
    );

    animation:bgmove 12s linear infinite;
}

@keyframes bgmove{

    0%{
        transform:translate(-10%,-10%) rotate(0deg);
    }

    100%{
        transform:translate(-10%,-10%) rotate(360deg);
    }
}

.login-box{

    position:relative;

    width:400px;

    background:rgba(22,27,34,0.95);

    backdrop-filter:blur(10px);

    border:1px solid rgba(255,255,255,0.08);

    border-radius:20px;

    padding:40px;

    z-index:2;

    box-shadow:
    0 0 25px rgba(156,93,229,0.2);
}

.logo{

    text-align:center;
    margin-bottom:25px;
}

.logo h1{

    color:white;

    font-size:30px;

    font-family:'Orbitron', sans-serif;

    margin-bottom:10px;
}

.logo p{

    color:var(--text-soft);
}

.input-field{

    width:100%;

    background:#0d1117;

    border:1px solid #30363d;

    padding:14px;

    color:white;

    border-radius:12px;

    margin-bottom:18px;

    outline:none;

    transition:0.3s;
}

.input-field:focus{

    border-color:var(--purple-main);

    box-shadow:
    0 0 15px rgba(156,93,229,0.4);
}

.btn-login{

    width:100%;

    padding:14px;

    border:none;

    border-radius:12px;

    cursor:pointer;

    font-weight:bold;

    color:white;

    background:
    linear-gradient(
        90deg,
        var(--pink-main),
        var(--purple-main),
        var(--blue-main)
    );

    transition:0.3s;
}

.btn-login:hover{

    transform:translateY(-2px);

    box-shadow:
    0 0 20px rgba(156,93,229,0.4);
}

.error-msg{

    color:#ff6b6b;
    margin-bottom:15px;
}

</style>

</head>

<body>

<div class="login-box">

    <div class="logo">

        <h1>🎮 IndieForge</h1>
        <p>Collaborative Game Development Workspace</p>

    </div>

    <?php
    if(isset($erro)){
        echo "<div class='error-msg'>$erro</div>";
    }
    ?>

    <form method="POST">

        <input
            type="text"
            name="user"
            class="input-field"
            placeholder="Developer ID"
            required
        >

        <input
            type="password"
            name="password"
            class="input-field"
            placeholder="Studio Password"
            required
        >

        <button
            type="submit"
            name="login"
            class="btn-login"
        >
            ENTER WORKSPACE
        </button>

    </form>

</div>

</body>
</html>

<?php
exit();
}

/* =====================================================
   MYSQL
===================================================== */

$c = new mysqli(
    "localhost",
    "user_projeto",
    "Senha123!",
    "projeto"
);

if ($c->connect_error) {
    die("Erro MYSQL");
}

/* =====================================================
   CRUD TAREFAS
===================================================== */

if (
    isset($_POST['salvar']) &&
    !empty($_POST['titulo'])
) {

    $titulo = $_POST['titulo'];
    $setor = $_POST['setor'];
    $status = $_POST['status'];

    $c->query("
        INSERT INTO tarefas
        (titulo, setor, status_tarefa)

        VALUES

        ('$titulo', '$setor', '$status')
    ");
}

if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    $c->query("
        DELETE FROM tarefas
        WHERE id=$id
    ");
}

/* =====================================================
   CHAT
===================================================== */

if (
    isset($_POST['enviar_chat']) &&
    !empty($_POST['mensagem'])
) {

    $usuario = $_SESSION['usuario'];
    $mensagem = $_POST['mensagem'];

    $c->query("
        INSERT INTO chat
        (usuario, mensagem)

        VALUES

        ('$usuario', '$mensagem')
    ");
}

/* =====================================================
   LISTAGEM
===================================================== */

$tarefas = $c->query("
    SELECT *
    FROM tarefas
    ORDER BY id DESC
");

$chat = $c->query("
    SELECT *
    FROM chat
    ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">

<title>IndieForge Workspace</title>

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Rajdhani:wght@400;600&display=swap" rel="stylesheet">

<style>

:root{

    --pink-main:#ff5c8a;
    --pink-soft:#f06292;

    --purple-main:#9c5de5;
    --purple-dark:#6a4c93;

    --blue-main:#3a86ff;
    --blue-dark:#00509d;

    --background:#0d1117;
    --card-bg:#161b22;

    --text-main:#f1f5f9;
    --text-soft:#94a3b8;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{

    background:#0d1117;

    color:white;

    font-family:'Rajdhani', sans-serif;

    display:flex;

    min-height:100vh;
}

/* SIDEBAR */

.sidebar{

    width:280px;

    background:#161b22;

    border-right:1px solid rgba(255,255,255,0.05);

    padding:25px;

    display:flex;

    flex-direction:column;

    justify-content:space-between;
}

.logo h2{

    font-family:'Orbitron', sans-serif;

    color:white;

    margin-bottom:5px;
}

.logo p{

    color:var(--text-soft);

    margin-bottom:30px;
}

.sidebar ul{

    list-style:none;
}

.sidebar ul li{

    margin-bottom:12px;
}

.sidebar ul li a{

    display:flex;

    align-items:center;

    gap:10px;

    text-decoration:none;

    color:var(--text-soft);

    background:#1c2128;

    padding:14px;

    border-radius:14px;

    transition:0.3s;
}

.sidebar ul li a:hover{

    background:
    linear-gradient(
        90deg,
        var(--pink-main),
        var(--purple-main)
    );

    color:white;

    transform:translateX(6px);

    box-shadow:
    0 0 15px rgba(156,93,229,0.4);
}

.logout{

    text-decoration:none;

    color:white;

    background:
    linear-gradient(
        90deg,
        #ff4d6d,
        #c9184a
    );

    padding:14px;

    border-radius:12px;

    text-align:center;
}

/* MAIN */

.main{

    flex:1;

    padding:40px;

    overflow-y:auto;
}

.topbar{

    margin-bottom:30px;
}

.topbar h1{

    font-family:'Orbitron', sans-serif;

    margin-bottom:10px;
}

.topbar p{

    color:var(--text-soft);
}

/* CARDS */

.card{

    background:#161b22;

    border-radius:20px;

    padding:25px;

    margin-bottom:25px;

    border:1px solid rgba(255,255,255,0.05);
}

.card h3{

    margin-bottom:20px;

    color:white;
}

/* FORM */

.input-group{

    display:flex;

    gap:15px;

    margin-bottom:15px;
}

input,
select{

    flex:1;

    background:#0d1117;

    border:1px solid #30363d;

    padding:14px;

    color:white;

    border-radius:12px;

    outline:none;
}

button{

    background:
    linear-gradient(
        90deg,
        var(--pink-main),
        var(--purple-main),
        var(--blue-main)
    );

    border:none;

    color:white;

    padding:14px 22px;

    border-radius:12px;

    cursor:pointer;

    font-weight:bold;
}

/* TASKS */

.task{

    background:#0d1117;

    padding:18px;

    border-radius:15px;

    margin-bottom:12px;

    border:1px solid rgba(255,255,255,0.05);

    display:flex;

    justify-content:space-between;

    align-items:center;
}

.task small{

    color:var(--text-soft);
}

.delete{

    color:#ff758f;

    text-decoration:none;
}

/* CHAT */

.chat-box{

    max-height:350px;

    overflow-y:auto;

    margin-bottom:20px;
}

.message{

    background:#0d1117;

    padding:15px;

    border-radius:15px;

    margin-bottom:12px;

    border-left:4px solid var(--purple-main);
}

.message strong{

    color:var(--pink-main);
}

.message span{

    color:var(--text-soft);

    font-size:13px;
}

</style>

</head>

<body>

<div class="sidebar">

    <div>

        <div class="logo">

            <h2>🎮 IndieForge</h2>
            <p>Workspace Hub</p>

        </div>

        <ul>

            <li>
                <a href="#">
                    📋 Dashboard
                </a>
            </li>

            <li>
                <a href="#">
                    💻 Programação
                </a>
            </li>

            <li>
                <a href="#">
                    🎨 Arte & Design
                </a>
            </li>

            <li>
                <a href="#">
                    🎵 Música & Áudio
                </a>
            </li>

            <li>
                <a href="#">
                    💬 Chat da Equipe
                </a>
            </li>

        </ul>

    </div>

    <a href="?logout=1" class="logout">
        🔒 Logout
    </a>

</div>

<div class="main">

    <div class="topbar">

        <h1>Workspace do Projeto</h1>

        <p>
            Ambiente colaborativo gamer para equipes de desenvolvimento.
        </p>

    </div>

    <!-- TAREFAS -->

    <div class="card">

        <h3>📌 Nova Tarefa</h3>

        <form method="POST">

            <div class="input-group">

                <input
                    type="text"
                    name="titulo"
                    placeholder="Título da tarefa"
                    required
                >

                <select name="setor">

                    <option>Programação</option>
                    <option>Arte & Design</option>
                    <option>Música & Áudio</option>
                    <option>Game Design</option>

                </select>

                <select name="status">

                    <option>Em Produção</option>
                    <option>Em Revisão</option>
                    <option>Concluído</option>

                </select>

            </div>

            <button type="submit" name="salvar">
                Criar Tarefa
            </button>

        </form>

    </div>

    <!-- LISTA -->

    <div class="card">

        <h3>🧩 Pipeline de Produção</h3>

        <?php while($row = $tarefas->fetch_assoc()) { ?>

            <div class="task">

                <div>

                    <strong>
                        <?php echo $row['titulo']; ?>
                    </strong>

                    <br>

                    <small>
                        <?php echo $row['setor']; ?>
                        •
                        <?php echo $row['status_tarefa']; ?>
                    </small>

                </div>

                <a
                    class="delete"
                    href="?delete=<?php echo $row['id']; ?>"
                >
                    Excluir
                </a>

            </div>

        <?php } ?>

    </div>

    <!-- CHAT -->

    <div class="card">

        <h3>💬 Chat da Equipe</h3>

        <div class="chat-box">

            <?php while($msg = $chat->fetch_assoc()) { ?>

                <div class="message">

                    <strong>
                        <?php echo $msg['usuario']; ?>
                    </strong>

                    <br>

                    <?php echo $msg['mensagem']; ?>

                    <br><br>

                    <span>
                        <?php echo $msg['criado_em']; ?>
                    </span>

                </div>

            <?php } ?>

        </div>

        <form method="POST">

            <div class="input-group">

                <input
                    type="text"
                    name="mensagem"
                    placeholder="Digite uma mensagem..."
                    required
                >

                <button
                    type="submit"
                    name="enviar_chat"
                >
                    Enviar
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>