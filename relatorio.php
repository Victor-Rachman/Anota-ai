<?php
require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

if ($_POST) {

  require 'model.php';

  $conn = conecta();
  $datai = $_POST['datai'];
  $dataf = $_POST['dataf'];
  $cancelados = isset($_POST['cancelados']) ? $_POST['cancelados'] : "";

  ob_start();
?>
  <!DOCTYPE html>
  <html lang="pt-br">

  <head>
    <meta charset="UTF-8">
    <title>Relatório - Monitor de Vendas</title>
    <style>
      body {
        font-family: sans-serif;
        font-size: 12px;
      }

      h1,
      h3 {
        text-align: center;
      }

      table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
      }

      th,
      td {
        border: 1px solid #ccc;
        padding: 6px;
        text-align: left;
      }

      th {
        background-color: #f2f2f2;
      }

      .right {
        text-align: right;
      }
    </style>
  </head>

  <body>
    <main>
      <center>
        <h1>Monitor de vendas</h1>
      </center>

      <?php
      $sql = " SELECT c.id_compra, c.status, c.data, u.nome, 
                vw.valor_total_compra as valor_total
         FROM compra c
         LEFT JOIN usuario u ON c.fk_usuario = u.id_usuario
         LEFT JOIN vw_valor_total_compra vw ON c.id_compra = vw.id_compra
         
         WHERE c.data BETWEEN :datai AND :dataf ";

      if ($cancelados == "checked") {
        $sql .= " AND c.status <> 'cancelado'";
      }

      $sql .= " ORDER BY c.data DESC";

      $select = $conn->prepare($sql);
      $select->bindParam(':datai', $datai);
      $select->bindParam(':dataf', $dataf);
      $select->execute();
      ?>

      <h3>Período de <?= date('d/m', strtotime($datai)) ?> a <?= date('d/m', strtotime($dataf)) ?></h3>
      <table>
        <thead>
          <tr>
            <th>Id</th>
            <th style='width: 100px;'>Sit</th>
            <th style='width: 50px;'>Data</th>
            <th style='width: 100px;'>Usuário<br>Prod</th>
            <th>Qtd</th>
            <th style='width: 70px;'>$ unit</th>
            <th style='width: 70px;'>$ Sub</th>
            <th style='width: 70px;'>$ Tot</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sqlItens = "select compra_produto.fk_produto, produto.nome, compra_produto.quantidade, 
                              compra_produto.valor_unitario, 
                              (compra_produto.valor_unitario * compra_produto.quantidade) as sub
                       from compra_produto inner join produto on compra_produto.fk_produto = produto.id_produto
                       where compra_produto.fk_compra = :id_compra 
                       order by produto.nome";

          $selectItens = $conn->prepare($sqlItens);

          while ($linha = $select->fetch()) {
            $id_compra = $linha['id_compra'];
            $status    = $linha['status'];
            $data      = $linha['data'];
            $nome_user = $linha['nome'];
            $valor_real = $linha['valor_total'];
          ?>
            <tr style="background-color: #f2f2f2;">
              <td align='right'><?= $id_compra ?></td>
              <td><?= $status ?></td>
              <td><?= date('d/m', strtotime($data)) ?></td>
              <td style='width: 300px;' colspan='5'><b><?= $nome_user ?></b></td>
            </tr>
            <?php
            $selectItens->bindParam(':id_compra', $id_compra, PDO::PARAM_INT);
            $selectItens->execute();
            $tot = 0;

            while ($linhaItens = $selectItens->fetch()) {
              $nome_prod      = $linhaItens['nome'];
              $quantidade     = $linhaItens['quantidade'];
              $valor_unitario = number_format($linhaItens['valor_unitario'], 2, ',', '.');
              $sub            = number_format($linhaItens['sub'], 2, ',', '.');
            ?>
              <tr>
                <td colspan='3'></td>
                <td><?= $nome_prod ?></td>
                <td align='right'><?= $quantidade ?></td>
                <td align='right'><?= $valor_unitario ?></td>
                <td align='right'><?= $sub ?></td>
                <td></td>
              </tr>
            <?php } ?>
            <tr>
              <td colspan="7" align='right'><b>Total da Compra:</b></td>
              <td align='right'><b>R$ <?= number_format($valor_real, 2, ',', '.') ?></b></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </main>
  </body>

  </html>

<?php
  $html = ob_get_clean();

  $options = new Options();
  $options->set('isRemoteEnabled', true);

  $dompdf = new Dompdf($options);
  $dompdf->loadHtml($html);
  $dompdf->setPaper('A4', 'Portrait');
  $dompdf->render();

  $dompdf->stream("relatorio_vendas.pdf", array("Attachment" => true));

  exit;
}

?>
<?php
include "_header.php"; ?>
<main>
  <center>
    <h1>Monitor de vendas</h1>
  </center>

  <!-- target="_blank" abre o PDF numa nova guia, mantendo o formulário acessível -->
  <form action='' method='post' target='_blank'>
    Data inicial<br>
    <input type='date' name='datai' value='<?= date('Y-m-d') ?>'><br><br>

    Data final<br>
    <input type='date' name='dataf' value='<?= date('Y-m-d') ?>'><br><br>

    <input type='checkbox' name="cancelados" value="checked" id="cancelados" checked>
    <label for="cancelados">Omitir cancelados</label><br><br>

    <input type='submit' value='Gerar PDF'><br>
  </form>
</main>
<?php
include "_rodape.php";
?>