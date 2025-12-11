<?php include('header.php'); ?>
<?php
$data_nascimento = $_POST['data_nascimento'];
$data_formatada = date("d/m", strtotime($data_nascimento));
$signos = simplexml_load_file("signos.xml");
function criarData($diaMes) {
    $p = explode("/", $diaMes);
    return strtotime(date("Y") . "-" . $p[1] . "-" . $p[0]);
}
$data_nasc_timestamp = criarData($data_formatada);
$signoEncontrado = null;
foreach ($signos->signo as $signo) {
    $inicio = criarData($signo->dataInicio);
    $fim = criarData($signo->dataFim);
    if ($fim < $inicio) {
        if ($data_nasc_timestamp >= $inicio || $data_nasc_timestamp <= $fim) {
            $signoEncontrado = $signo; break;
        }
    }
    if ($data_nasc_timestamp >= $inicio && $data_nasc_timestamp <= $fim) {
        $signoEncontrado = $signo; break;
    }
}
?>
<div class="container mt-5">
    <div class="card bg-secondary text-light p-4 mx-auto" style="max-width: 500px;">
        <?php if ($signoEncontrado): ?>
            <h2 class="text-center mb-3">Seu signo é: <strong><?php echo $signoEncontrado->signoNome; ?></strong></h2>
            <p class="text-center"><?php echo $signoEncontrado->descricao; ?></p>
        <?php else: ?>
            <h3 class="text-center text-danger">Não foi possível identificar seu signo.</h3>
        <?php endif; ?>
        <a href="index.php" class="btn btn-light mt-3 w-100">Voltar</a>
    </div>
</div>
</body>
</html>