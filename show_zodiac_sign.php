<?php include("layouts/header.php");
$data=$_POST["data_nascimento"] ?? "";
$signos=simplexml_load_file("signos.xml");
$md=date("m-d",strtotime($data));
function dentro($m,$i,$f){return ($i<=$f)?($m>=$i&&$m<=$f):($m>=$i||$m<=$f);}
$e=null; foreach($signos->signo as $s){$i=DateTime::createFromFormat("d/m",$s->dataInicio)->format("m-d");$f=DateTime::createFromFormat("d/m",$s->dataFim)->format("m-d"); if(dentro($md,$i,$f)){$e=$s;break;}}
?>
<div class="glass card p-5 fade-in">
<?php if($e): ?>
<div class="display-1 text-center"><?= $e->emoji ?></div>
<h1 class="text-center glow"><?= $e->signoNome ?></h1>
<p class="text-center"><?= $e->descricao ?></p>
<p><strong>Período:</strong> <?= $e->dataInicio ?> até <?= $e->dataFim ?></p>
<?php endif; ?>
<a href="index.php" class="btn btn-outline-light w-100">Voltar</a>
</div></div></body></html>