
<!DOCTYPE html>
<html lang="pt-br">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">
        <title>App Pedidos</title>
        <link href="../Components/style-cupom.css" rel="stylesheet" type="text/css">
    </head>

 <?php
   include_once '../App/conexao_postgre_db.php';
   $id_venda = $_GET['id_venda'];
  $sql = "SELECT * FROM tb_vendas V INNER JOIN tb_clientes C ON V.cliente = C.id_cliente WHERE id_venda = '$id_venda'";
   $lista = $conexao->query($sql);
   $dado = $lista->fetch(PDO::FETCH_ASSOC);
   if(isset($cliente)){
   ?>
<table class="printer-ticket" id="nota-geral">
 	<thead>
		<tr>
			<th class="title" colspan="3">App Pedidos</th>
		</tr>
		<tr>
			<th colspan="3" > 
				<?php
       date_default_timezone_set('America/Sao_Paulo');
       $data = date('d-m-Y H:i:s');
       echo $data;
       ?></th>
		</tr>
		<tr>
			<th colspan="3">
			<?php
				echo 'Cliente<br>';
				echo $dado['nome_cliente'].'<br>';
				$cpf = $dado['cpf_cliente'];
         $um     = substr($cpf, 0, 3);
         $dois   = substr($cpf, 3, 3);
         $tres   = substr($cpf, 6, 3);
         $quatro = substr($cpf, 9, 2);

         $listar_cpf = "$um.$dois.$tres-$quatro";
				echo "xxx.xxx.xxx-".$quatro;
			?>	
			</th>
		</tr>
		<tr>
			<th class="ttu" colspan="3">
				<b>Nota de Compra</b><br>
				<b>Nº <?= $dado['id_venda'];?></b><br>
			</th>
		</tr>
	</thead>
	<tbody>
 <?php
 include_once '../App/conexao_postgre_db.php';
 $sql = "SELECT * FROM tb_pedidos_venda PD INNER JOIN tb_vendas V ON PD.venda = V.id_venda INNER JOIN tb_produtos P ON PD.produto = P.id_produto  WHERE id_venda = '$id_venda'";
 $lista = $conexao->query($sql);
 while($dados = $lista->fetch(PDO::FETCH_ASSOC)):
   ?>
		<tr class="top">
			<td colspan="3"><?= $dados['nome_produto'];?></td>
		</tr>
		<tr>
			<td>R$ <?= number_format($dados['preco_venda'], 2, ',', '.');?></td>
			<td><?= $dados['quantia'];?></td>
			<td>R$ <?= number_format($dados['sub_total'], 2, ',', '.');?></td>
		</tr>
		 <?php endwhile; ?>
	</tbody>
	<tfoot>
		<tr class="sup ttu p--0">
			<td colspan="3">
				<b>Totais</b>
			</td>
		</tr>
		
		<tr class="ttu">
			<td colspan="2">Taxa de serviço</td>
			<td align="right">R$ 0,00</td>
		</tr>
		<tr class="ttu">
			<td colspan="2">Total</td>
			<td align="right">R$ <?= number_format($dado['valor'], 2, ',', '.');?></td>
		</tr>
		<tr class="ttu">
			<td colspan="2">Pagt</td>
			<td align="right"><?= $dado['pagamento'];?></td>
		</tr>
		<tr class="sup ttu p--0">
			<td colspan="3">
				<b>Pagamentos</b>
			</td>
		</tr>
		<tr class="sup">
			<td colspan="3" align="center">
					<button id="btn-nota"  onclick=javascript:window.print()>Imprimir</button>
			</td>
		</tr>
	</tfoot>
</table>
<?php }else{
$sql = "SELECT * FROM tb_vendas  WHERE id_venda = '$id_venda'";
   $lista = $conexao->query($sql);
   $dado = $lista->fetch(PDO::FETCH_ASSOC);	
?>
<table class="printer-ticket" id="nota-geral">
 	<thead>
		<tr>
			<th class="title" colspan="3">App Pedidos</th>
		</tr>
		<tr>
			<th colspan="3" > 
				<?php
       date_default_timezone_set('America/Sao_Paulo');
       $data = date('d-m-Y H:i:s');
       echo $data;
       ?></th>
		</tr>
		<tr>
			<th colspan="3">
			<?php
				echo 'Cliente<br>';
				echo 'Cliente <br>';
				
				echo "xxx.xxx.xxx-xx";
			?>	
			</th>
		</tr>
		<tr>
			<th class="ttu" colspan="3">
				<b>Nota de Compra</b><br>
				<b>Nº <?= $dado['id_venda'];?></b><br>
			</th>
		</tr>
	</thead>
	<tbody>
 <?php
 include_once '../App/conexao_postgre_db.php';
 $sql = "SELECT * FROM tb_pedidos_venda PD INNER JOIN tb_vendas V ON PD.venda = V.id_venda INNER JOIN tb_produtos P ON PD.produto = P.id_produto  WHERE id_venda = '$id_venda'";
 $lista = $conexao->query($sql);
 while($dados = $lista->fetch(PDO::FETCH_ASSOC)):
   ?>
		<tr class="top">
			<td colspan="3"><?= $dados['nome_produto'];?></td>
		</tr>
		<tr>
			<td>R$ <?= number_format($dados['preco_venda'], 2, ',', '.');?></td>
			<td><?= $dados['quantia'];?></td>
			<td>R$ <?= number_format($dados['sub_total'], 2, ',', '.');?></td>
		</tr>
		 <?php endwhile; ?>
	</tbody>
	<tfoot>
		<tr class="sup ttu p--0">
			<td colspan="3">
				<b>Totais</b>
			</td>
		</tr>
		
		<tr class="ttu">
			<td colspan="2">Taxa de serviço</td>
			<td align="right">R$ 0,00</td>
		</tr>
		<tr class="ttu">
			<td colspan="2">Total</td>
			<td align="right">R$ <?= number_format($dado['valor'], 2, ',', '.');?></td>
		</tr>
		<tr class="ttu">
			<td colspan="2">Pagt</td>
			<td align="right"><?= $dado['pagamento'];?></td>
		</tr>
		<tr class="sup ttu p--0">
			<td colspan="3">
				<b>Pagamentos</b>
			</td>
		</tr>
		<tr class="sup">
			<td colspan="3" align="center">
					<button id="btn-nota"  onclick=javascript:window.print()>Imprimir</button>
			</td>
		</tr>
	</tfoot>
</table>
<?php } ?>