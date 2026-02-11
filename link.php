<?php
session_start();
require_once("controles/usuarios.php");
require_once("controles/links.php");
require_once("controles/categorias.php");
include 'pagination.class.php';
if (checarUsuario()) {
require_once("cabecalho.php");
if($_SESSION['admin']){
}
$links = listarlinks();
$categorias = listarCategorias();
?>
<style id="checkme">
	.page-2content {
	    padding-left: 240px !important;
		padding-right: 240px !important;
	}
	</style>
        <div id="conteudo-painel" style="padding-left: 0px;" class="table-responsive container">
<?php if ($links) { ?>
                <div class="mb-5 form-group float-left">
                    <input type="text" class="pesquisar form-control" placeholder="Pesquisar...">
                </div> 
				<div class="h3 mt-5 row align-items-center justify-content-end">
                <i onclick="$('#cadastro').modal()" class="btn btn-outline-info text-dark fas fa-plus"> Adicionar</i>
            </div>
                <table class='table table-bordered table-hover'>
                    <caption>Links</caption>
                    <thead class="thead-dark">
                        <tr align="center">
						    
						    <th class='nomecol' scope="col" ><font  color="white"><i class="fa fa-connectdevelop"> ID Link</th>
							<th class='nomecol' scope="col" ><font  color="white"><i class="fa fa-connectdevelop"> ID Categoria</th>
						    <th class='nomecol' scope="col" ><font  color="yellow"><i class="fa fa-photo"></i> Logo</th>
							<th class='nomecol' scope="col" ><font  color="yellow"><i class="fa fa-type"></i> Tipo</th>
						    <th class='nomecol' scope="col" ><font  color="blue"><i class="fa fa-link"></i> Link</th>
                            <th class='nomecol' scope="col" ><font  color="white"><i class="fa fa-address-card"> Titulo</th>
							<th class='nomecol' scope="col" ><font  color="orange"><i class="fa fa-box"> Categoria</th>
                            <th class='nomecol' style="width: 5%" scope="col"><font  color="red">Del</th>
                            <th class='nomecol' style="width: 5%" scope="col"><font  color="grey">Edit</th>
							<th class='nomecol' style="width: 5%" scope="col"><font  color="grey">play</th>
							
                            <th class='semresultado' scope='col'>Nenhum resultado</th>
                        </tr>
                    </thead>
					


					<?php 
                        if ($links){
                            foreach($links as $link) { 
                                $dados[] = array(
                                    'id_link'        => $link['id_link'],
                                    'logo_link'      => $link['logo'],
                                    'nome_link'      => $link['nome_link'],
                                    'link_link'      => $link['link_link'],
                                    'id_categoria'   => $link['id_categoria'],
                                    'nome_categoria' => nomeCategoria($link['id_categoria']
									)
                                );
                            }
							
							
                            if (count($dados)) {
                                $pagination = new pagination($dados, (isset($_GET['page']) ? $_GET['page'] : 1), 50);
                                $pagination->setShowFirstAndLast(false);
                                $pagination->setMainSeperator(' | ');
                                $dadosPages = $pagination->getResults();
                                if (count($dadosPages) != 0) {
                                    $pageNumbers = '<div class="numbers">'.$pagination->getLinks($_GET).'</div>';
                                    echo '<tbody id="conteudo">';
                                        foreach ($dadosPages as $dadosArray) {
                                            echo '<tr class="post" align="center">';
											
											
                                                echo '<td style="text-align: center; vertical-align: middle;">'.$dadosArray['id_link'].'</td>';
												echo '<td style="text-align: center; vertical-align: middle;">'.$dadosArray['id_categoria'].'</td>';
                                                echo '<td><img src='.'"'.$dadosArray['logo_link'].'"'.'style="text-align:center; vertical-align:middle; width:45px; height:45px;" /></td>';
                                                echo '<td style="text-align: center; vertical-align: middle;">  [ '.$dadosArray['nome_categoria'].' ]  </td>';
												echo '<td style="text-align: center; vertical-align: middle;">'.$dadosArray['link_link'].'</td>';
												echo '<td style="text-align: center; vertical-align: middle;">'.$dadosArray['nome_link'].'</td>';
                                                echo '<td style="text-align: center; vertical-align: middle;">  [ '.$dadosArray['nome_categoria'].' ]  </td>';

                                                echo '<td><button class="btn btn-outline-danger" onclick="removerConfirma('."'".$dadosArray['id_link']."'".','."'".$dadosArray['nome_link']."'".')"><i class="far fa-trash-alt"></i></button></td>';
                                                echo '<td><button class="btn btn-outline-secondary" onclick="editarConfirma('."'".$dadosArray['id_link']."'".','."'".$dadosArray['nome_link']."'".','."'".$dadosArray['link_link']."'".','."'".$dadosArray['id_categoria']."'".','."'".$dadosArray['logo_link']."'".')"><i class="fas fa-edit"></i></button></td>';
												echo '<td><button class="btn btn-outline-primary" onclick="Play('."'".$dadosArray['id_link']."'".','."'".$dadosArray['nome_link']."'".','."'".$dadosArray['link_link']."'".','."'".$dadosArray['id_categoria']."'".','."'".$dadosArray['logo_link']."'".')"><i class="fas fa-play"></i></button></td>';
                                            echo '</tr>';
                                        }
                                    echo '</tbody>';
                                }else{
                                    $pagina = $_GET['page'];
                                    $pagina = $pagina - 1;
                                    if($pagina >= 1){
                                        $pagina = (string)$pagina;
                                         echo '<script>history.go(-1)</script>';
                                    }
                                }
                            }
                        }
                    ?>
					
					
                </table>
				
				
				<?php echo $pageNumbers; ?>
                <div class='semresultado'>Nenhum resultado</div>
                <i id="totop" class="btn btn-outline-info text-dark fas fa-angle-double-up"> Inicio</i>
				
        <?php
        }
        ?>
            <div class="h3 mt-5 row align-items-center justify-content-center">
                <i onclick="$('#cadastro').modal()" class="btn btn-outline-info text-dark fas fa-plus"> Adicionar</i>
            </div>
			<div class="h3 mt-5 row align-items-center justify-content-center">
                <i onclick="Play('<?=$link['id_link']?>','', '<?=$link['link_link']?>', '', '')" class="btn btn-outline-info text-dark fas fa-play"> Testar</i>
				
            </div>
        </div>
    </div>

  </main>
  <!-- page-content" -->
</div>
<!-- Cadastro Inicio -->
<div class="modal fade" id="cadastro" tabindex="-1" role="dialog" aria-labelledby="Cadastrar" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Adicionar Link</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="cadastro-form">
            <div class="container">
                <div class="form-group">
                    <label>Nome:</label>
                    <input type="text" class="form-control" name="nome" placeholder="Nome do Link" required autofocus>
                    <small class="form-text text-muted">Campo único!</small>
                </div>
                <div class="form-group">
                    <label>Logo:</label>
                    <input type="text" class="form-control" name="logo" placeholder="Link da Imagem" required>
                </div>
                <div class="form-group">
                    <label>Url:</label>
                    <input type="text" class="form-control" name="link" placeholder="Url do Link" required>
                </div>
                <div class="form-group">
                  <label>Categoría:</label>
                  <div class="ml-0 row">
                    <select class="selectpicker" title="Categoria" name="categoria" required>
                    <?php if ($categorias) {
                      foreach($categorias as $categoria) {?>
                      <option value="<?= $categoria['id']?>" > <?= $categoria['nome']?> </option>
                    <?php } } ?>
                    </select>
                  </div>
                </div>
                <button type="submit" class="btn btn-danger">Adicionar</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- Cadastro Fim-->
<!-- Remove Inicio -->
<div class="modal fade" id="remover" tabindex="-1" role="dialog" aria-labelledby="Cadastrar" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tem certeza?</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div id="remover-conteudo" class="modal-body"></div>
    </div>
  </div>
</div>
<!-- Remove Fim-->
<!-- Edita Inicio -->
<div class="modal fade" id="editar" tabindex="-1" role="dialog" aria-labelledby="Cadastrar" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar Link</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="editar-form">
            <div class="container">
                  <input type="hidden" name="id" id="idE">
                <div class="form-group">
                    <label>Nome:</label>
                    <input type="text" class="form-control" id="nomeE" name="nome" placeholder="Nome do Link" required autofocus>
                    <small class="form-text text-muted">Campo único!</small>
                </div>
                <div class="form-group">
                    <label>Logo:</label>
                    <input type="text" class="form-control" id="logoE" name="logo" placeholder="Link da Imagem" required>
                </div>
                <div class="form-group">
                    <label>Url:</label>
                    <input type="text" class="form-control" id="linkE" name="link" placeholder="Url do Link" required>
                </div>
                <div class="form-group">
                  <label>Categoría:</label>
                  <div class="ml-0 row">
                    <select class="selectpicker" title="Categoría" id="categoriaE" name="categoria" required>
                  <?php  if ($categorias) { 
                          foreach($categorias as $categoria) {?>
                      <option value="<?= $categoria['id']?>" > <?= $categoria['nome']?> </option>
                    <?php } } ?>
                    </select>
                  </div>
                </div>
                <button type="submit" class="btn btn-danger"><i class="fas fa-save"></i> Salvar</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- Edita Fim-->
<!-- Play Inicio -->
<div class="modal fade" id="play" tabindex="-1" role="dialog" aria-labelledby="Cadastrar" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Testar Último Conteúdo Adicionado</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="editar-form">
            <div class="container">
                  <input type="hidden" name="id" id="idE">
                
                
                <div class="form-group">
                    
                    <?php 
                        if ($links){
                            foreach($links as $link) { 
                                $dados[] = array(
                                    
                                    'link_link'      => $link['link_link'],
                                    
									);   
                            }
  
                        }
                    ?>

				<center><td> 
				<?php

				echo '<video width="320" height="240" controls>
  <source src="' . $link['link_link'] . '" type="video/mp4"> </video>' ?> 
  
</td></center>
				
                </div>
                
                
            </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- play Fim-->
</body>
<script>
    function removerConfirma(id,nome) {
        $('#remover-conteudo').html('<div class="alert alert-danger" role="alert"><strong> Remover </strong>' + nome + '?</div><button onclick="remover(' + id + ')" type="submit" class="btn btn-danger float-right">Remover</button>');
        $('#remover').modal();
    }

    function editarConfirma(id,nome, link, categoria, logo) {
        $('#idE').val(id);
        $('#nomeE').val(nome);
        $('#logoE').val(logo);
        $('#linkE').val(link);
        if (categoria !== "") {
          $('#categoriaE').val(categoria);
          $('#categoriaE').selectpicker('render');
        }
        $('#editar').modal();
    }
	
	function Play(id,nome, link, categoria, logo) {
        $('#idE').val(id);
		$('#nomeE').val(nome);
        $('#logoE').val(logo);
        $('#linkE').val(link);
		if (categoria !== "") {
          $('#categoriaE').val(categoria);
          $('#categoriaE').selectpicker('render');
        }
        $('#play').modal();
    }
	
	
	

    function remover(id) {
        $.ajax({
            type: "POST",
            url: "controles/remover-link.php",
            data: {id: id},
            success: function(data) {
                location.reload();
            }
        });
    }

    $( "#cadastro-form" ).submit(function( event ) {
        $.ajax({
            type: "POST",
            url: "controles/adicionar-link.php",
            data: $("#cadastro-form").serialize(),
            success: function(data) {
                location.reload();
            },
            error: function (data) {
              resultado(data.responseText);
            }
        });
        event.preventDefault();
    });

    $( "#editar-form" ).submit(function( event ) {
        $.ajax({
            type: "POST",
            url: "controles/editar-link.php",
            data: $("#editar-form").serialize(),
            success: function(data) {
                location.reload();
            },
            error: function (data) {
              resultado(data.responseText);
            }
        });
        event.preventDefault();
    });
	
speed_to_top = 1000;   
    $('#totop').click(function () {
        $('body,html').animate({
            scrollTop: 0
        }, speed_to_top);
        return false;
    });
    $('#totop').hide();
    $(window).scroll(function () {
        if ($(this).scrollTop() > 50) {
            $('#totop').fadeIn();
        } else {
            $('#totop').fadeOut();
        }
    });
</script>
<?php require_once("comum.php");
require_once("alerta.php"); ?>
</html>
<?php 
} else {
    header("Location: index.php");
    die();
}
?>