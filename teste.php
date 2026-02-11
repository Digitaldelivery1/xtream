<?php
session_start();
require_once("controles/usuarios.php");
require_once("controles/listas.php");
if (checarUsuario()) {
require_once("cabecalho.php");
$usuarios = listarUsuarios();
$listas = listarListas();
$buscar = ("SELECT * FROM usuario WHERE id_criador = ".$_SESSION['id_usuario']." AND dia = 1");
$resut = mysqli_query($conexao, $buscar);
$credito2 = mysqli_num_rows($resut);
$buscar = "SELECT * FROM usuario WHERE id_usuario = ".$_SESSION['id_usuario']."";
$resut = mysqli_query($conexao, $buscar);
while($usuario2 = mysqli_fetch_array($resut)){
$creditos = $credito2;
$credito = $usuario2['credito'];}
?>
<style id="checkme">
	.page-2content {
	    padding-left: 240px !important;
		padding-right: 240px !important;
	}
	</style>
        <div id="conteudo-painel" style="padding-left: 0px;" class="table-responsive container">
			<?php if ($usuarios) { ?>
                <div class="mb-5 form-group float-right">
                </div>
				<div class="mb-5 form-group float-left">
                    <input type="text" class="pesquisar form-control" placeholder="Pesquisar...">
                </div>
				<table class='table table-bordered table-hover'>
                    <caption>Usuários</caption>
				<thead class="thead-dark">
					<tr align="center">
						<th class='nomecol' style="width: 10%" scope="col"><font  color="white"><i class="fa fa-address-card"> Cliente</th>
						<th class='nomecol' style="width: 5%" scope="col"><font  color="#7B68EE"><i class="fa fa-user-circle-o"></i> Login</th>
						<th class='nomecol' style="width: 5%" scope="col"><font  color="#FF0000"><i class="fa fa-lock"> Senha</th>
						<th class='nomecol' style="width: 1%" scope="col"><font  color="#FFFF00"><i class="fa fa-plug"> Conexão</th>
						<th class='nomecol' style="width: 5%" scope="col"><font  color="#7B68EE"><i class="fa fa-user-circle"> Gerente</th>
                        <th class='nomecol' style="width: 5%" scope="col"><font  color="#00FF00"><i class="fa fa-cloud"> Status</th>
                        <th class='nomecol' style="width: 12%" scope="col"><font  color="#DCDCDC"><i class="fa fa-file-text"> Listas</th>
						<th class='nomecol' style="width: 10%" scope="col"><font  color="#FF00FF"><i class="fa fa-calendar"> Expirar</th>
						<th class='nomecol' style="width: 5%" scope="col"><font  color="white"><i class="fa fa-cog"> Opções</th>
					</tr>
				</thead>
                <tbody id="conteudo">
					<?php foreach($usuarios as $usuario) { ?>
					<?php
					$ip = $_SERVER["REMOTE_ADDR"];
					$logs = ("SELECT * FROM logs WHERE id_usuario = ".$usuario['id_usuario']." AND ip = '$ip' limit 1");
					$resut = mysqli_query($conexao, $logs);
					$log = mysqli_num_rows($resut);
					?>
                    <?php if ($usuario['dia'] == 1){ ?>
					<?php if ($usuario['admin'] == 0) if ($usuario['vendedor'] == 0) { ?>
					<?php
					$hoje = date('Y-m-d');
					$data = $usuario['data'];
					$a = explode("-","$data");
					$b = explode("-","$hoje");
					$antiga= mktime(0, 0, 0, $b[1], $b[2], $b[0]);
					$atual= mktime(0, 0, 0, $a[1], $a[2], $a[0]);
					$diferenca= $atual-$antiga;
					$datas = floor($diferenca/84600);
				    $data1 = "1"; $data2 = $datas;
					if($data1 <= $data2){
					echo "";
					} else {
					$id_usuario = $usuario['id_usuario'];
					$estado = "0";
					$result = "UPDATE usuario SET estado_usuario='$estado' WHERE id_usuario='$id_usuario'";
					$atualiza = mysqli_query($conexao, $result);}
					?>
					<?php
                    $passwords = "SELECT * FROM passwords WHERE id_usuario = ".$usuario['id_usuario']."";
                    $resut = mysqli_query($conexao, $passwords);
                    while($password = mysqli_fetch_array($resut)){
			$senha_link = $password['senha'];
					?>
					<tr>
							<td align="center"> <?=$usuario['nome_usuario']?> </td>
							<td align="center"> <?=$usuario['login_usuario']?> </td>
							<td align="center"> <?php echo $password['senha'];} ?> </td>
							<td align="center"> <?php if ($usuario['conectado'] == 0) {echo "Ilimitada";} else {echo "".$log." / ".$usuario['conectado']."";} ?> </td>
							<td align="center"> <?php echo $usuario['criador'] ? $usuario['criador']['nome_usuario'] : 'Sistema'; ?> </td>
                            <td align="center"> <?php if($data1 <= $data2){ echo "Ativado"; } else { echo "Desativado"; } ?> </td>
							<td align="center"> <?php foreach (listasUsuario($usuario["id_usuario"]) as $lista) {echo '[ '.$lista['nome_lista'].' ]';$id_lista=$lista['id_lista'];} ?> </td>
							<td align="center"> <?php if($data1 <= $data2){ echo "Dia ".$datas.""; } else { echo "Expirou Dia ".$usuario["dia"].""; } ?> </td>
							<td style="display: contents;">
								<div class="dropdown">
									<style>.no-zero { padding-top: 0px; padding-bottom: 0px; position: relative; }</style>
									<button class="btn btn-info" type="button" data-toggle="dropdown" aria-expanded="false" style="top: 3px; margin: 0 auto; position: relative; display: block">Opções<span class="fa fa-caret-down" style="left: 4px; position: relative" aria-hidden="true"></span></button>
									<style>.pointer { cursor: pointer; border:none }</style>
									<ul class="no-zero dropdown-menu pointer" x-placement="bottom-start">
                                        <li align="center"><a  class='btn btn-outline-secondary' onclick="obterLink('<?=$usuario['id_usuario']?>','<?=$usuario['acesso']; ?>','<?=$usuario['login_usuario']; ?>','<?=$senha_link; ?>','<?=$id_lista;?>')" style="width: 100%; display: block; padding: 5px"><i class="fas fa-link"></i> Obter Lista</a></li>
									    <?php if($creditos <= $credito){ ?>
										<li align="center"><a class='btn btn-outline-secondary' onclick="migrarConfirma('<?=$usuario['id_usuario']?>', '<?=$usuario['nome_usuario']; ?>')" style="width: 100%;display: block;padding: 5px;top: -10px;"><i class="fas fa-user"></i> Migrar</a></li>										
					                    <?php } ?>
										<?php if($_SESSION['admin']) { ?>
                                        <li align="center"><a class='btn btn-outline-secondary' onclick="migrarConfirma('<?=$usuario['id_usuario']?>', '<?=$usuario['nome_usuario']; ?>')" style="width: 100%;display: block;padding: 5px;top: -10px;"><i class="fas fa-user"></i> Migrar</a></li>
										<?php } ?>
										<li align="center"><a class='btn btn-outline-secondary' onclick="verLogs('<?=$usuario['id_usuario']?>')" style="width: 100%; display: block; padding: 5px"><i class="fas fa-clipboard-list"></i> Logs</a></li>
										<li align="center"><a  class='btn btn-outline-secondary' onclick="removerConfirma('<?=$usuario['id_usuario']?>', '<?=$usuario['nome_usuario']; ?>')" style="width: 100%; display: block; padding: 5px"><i class="far fa-trash-alt"></i> Excluir</a></li>
									</ul>
								</div>
							</td>
						</tr>
					<?php } ?>
					<?php } ?>
					<?php } ?>
				</tbody>
			</table>
        <?php
        }
        ?>
             <div class="h3 mt-5 row align-items-center justify-content-center">
             <i onclick="$('#cadastro').modal()" class="btn btn-outline-info text-dark fas fa-user-plus"></i>
            </div>
        </div>
    </div>
  </main>
<!-- page-content" -->
</div>
<!-- Cadastro Inicio -->
<div class="modal fade" id="cadastro" tabindex="-1" role="dialog" aria-labelledby="Cadastrar" aria-hidden="true" data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="TituloModalLongoExemplo">Adicionar Teste</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body" style="max-height:460px; overflow-y:auto;">
				<form id="cadastro-form">
				<div class="container">
                <div class="form-group">
                    <label>Nome:</label>
                    <input type="text" class="form-control" name="nome" placeholder="Nome" value="<?php $gerador = rand(8,8); $valor = substr(str_shuffle("abcdefghijlkmnopqrstuvxyzwABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $gerador); echo $valor; ?>">
                    <small class="form-text text-muted">Deixa gerar um nome automático se não quiser colocar</small>
                </div>
                <div class="form-group">
                    <label>Login:</label>
                    <input type="text" class="form-control" name="login" placeholder="Login" value="<?php echo rand(1,999999);?>">
                    <small class="form-text text-muted">Deixa gerar um login automático se não quiser colocar</small>
                </div>
                <div id="sC">
                    <div id="divSenhaC" class="form-group">
                    <label>Senha:</label>
                    <input type="password" class="form-control" name="senha" placeholder="Senha" value="<?php echo rand(1,999999);?>">
                    <small class="form-text text-muted">Deixa gerar uma senha automático se não quiser colocar</small>
                </div>
						</div>
						<div class="form-group">
							<label>Listas:</label>
							<div class="ml-0 row">
								<select name="lista" class="selectpicker" title="Listas" required autofocus>
									<?php if ($listas) { 
										foreach ($listas as $lista) {?>
											<option value="<?=$lista['id_lista']?>"><?=$lista['nome_lista']?></option>
										<?php  } 
									} ?>
								</select>
							</div>
						</div>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="submit" form="cadastro-form" class="btn btn-danger">Adicionar</button>
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
			</div>			
		</div>
	</div>
</div>
<!-- Cadastro Fim-->
<!-- Obter Link Inicio -->
<div class="modal fade" id="obter-link" tabindex="-1" role="dialog" aria-labelledby="Cadastrar" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="TituloModalLongoExemplo2">Link</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="obter-link-form">
                    <div class="container">
                        <div class="form-group">
                            <label>Login:</label>
                            <input type="text" class="form-control" id="link-login" placeholder="Login" value="" disabled>
                        </div>
                        <div>
                            <div class="form-group">
                                <label>Senha:</label>
                                <input type="text" class="form-control" id="link-senha" placeholder="Senha" value="" disabled>
                            </div>
							
							<div class="form-group">
                                <label>Dns:</label>
                                <input type="text" class="form-control" id="copiardns1" placeholder="Dns" value="<?php echo "http://" . $_SERVER['SERVER_NAME'] ?>/api.php" disabled>
                            </div>
							
							
                            <div class="form-group">
							<label>Link M3u:</label>
                                <input type="text" class="form-control" id="link-url" placeholder="Link" value="">
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" id="link-encurtado-url" placeholder="Link encurtado" value="">
                            </div>
                            <button type="button" onclick="copiar()" class="btn btn-danger">Copiar</button>
                            <button type="button" onclick="encurtar()" class="btn btn-danger">Encurtar</button>
                            <button type="button" onclick="copiar_encurtado()" class="btn btn-danger">Copiar Encurtado</button>
                            <button type="button" onclick="" id="btn-baixar-link" class="btn btn-info">Baixar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Obter link fim-->
<!-- Remove Inicio -->
<div class="modal fade" id="remover" tabindex="-1" role="dialog" aria-labelledby="Cadastrar" aria-hidden="true" data-backdrop="static" data-keyboard="false">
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
<?php if($_SESSION['admin']) { ?>
	<!-- Migrar Inicio -->
	<div class="modal fade" id="migrar" tabindex="-1" role="dialog" aria-labelledby="Cadastrar" aria-hidden="true" data-backdrop="static" data-keyboard="false">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Migrar para Cliente</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div id="migrar-conteudo" class="modal-body"></div>
			</div>
		</div>
	</div>
	<!-- Migrar Fim-->
<?php } ?>
<?php if($_SESSION['vendedor']) { ?>
<?php if($creditos <= $credito){ ?>
		<!-- Migrar Inicio -->
		<div class="modal fade" id="migrar" tabindex="-1" role="dialog" aria-labelledby="Cadastrar" aria-hidden="true" data-backdrop="static" data-keyboard="false">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">Migrar para Cliente</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div id="migrar-conteudo" class="modal-body"></div>
				</div>
			</div>
		</div>
		<!-- Migrar Fim-->
<?php } ?>
<?php } ?>
</body>
<script>
    function removerConfirma(id,nome) {
        $('#remover-conteudo').html('<div class="alert alert-danger" role="alert"><strong> Remover </strong>' + nome + '?</div><button type="button" class="btn btn-secondary float-right" style="margin-left:10px" data-dismiss="modal">Fechar</button><button onclick="remover(' + id + ')" type="submit" class="btn btn-danger float-right">Remover</button>');
        $('#remover').modal();
    }
	
    function obterLink(id,acesso,login,senha,id_lista) {
        $('#link-login').val(login);
	$('#link-senha').val(senha);
        $('#obter-link').modal();

	var url = window.location.href.replace('teste.php','exibir.php');
	var linkAcesso = url+'?usuario='+acesso+'&lista='+id_lista+'&tipo=m3u_plus';

	document.querySelector('#btn-baixar-link').setAttribute('onclick','window.location.href="'+linkAcesso+'"');

	$('#link-url').val(linkAcesso);
    }
    function encurtar() {
	var valor = $("#link-url").val();
	$.getJSON( "https://is.gd/create.php?callback=?", {
	    url: valor,
	    format: "json"
	}).done(function( data ) {
            let novolink = data.shorturl;
            if(novolink!==undefined) $("#link-encurtado-url").val(novolink);
            else $("#link-encurtado-url").val("Erro Link");
	});
    }
    function copiar() {
	var copyText = document.getElementById("link-url");
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        document.execCommand("copy");  
    }
    function copiar_encurtado() {
        var copyText = document.getElementById("link-encurtado-url");
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        document.execCommand("copy");
    }
	
	function migrarConfirma(id,nome) {
        $('#migrar-conteudo').html('<div class="alert alert-warning" role="alert"><strong> Deseja Migrar o teste </strong>' + nome + ' para Cliente? <br /> Você não poderá Desfazer essa operação.</div><button onclick="migrar(' + id + ')" type="submit" class="btn btn-success">Sim, Prossiga!</button>');
        $('#migrar').modal();
    }
    $( "#cadastro-form" ).submit(function( event ) {
		$.ajax({
			type: "POST",
			url: "controles/adicionar-teste.php",
			data: $("#cadastro-form").serialize(),
			success: function(data) {
				location.reload();
			},
			error: function(data) {
			  resultado(data.responseText);
			}
		});
		event.preventDefault();
    });
	function setCookie(name,value,days) {
		var expires = "";
		if (days) {
			var date = new Date();
			date.setTime(date.getTime() + (days*24*60*60*1000));
			expires = "; expires=" + date.toUTCString();
		}
		document.cookie = name + "=" + (value || "")  + expires + "; path=/";
	}
	function getCookie(name) {
		var nameEQ = name + "=";
		var ca = document.cookie.split(';');
		for(var i=0;i < ca.length;i++) {
			var c = ca[i];
			while (c.charAt(0)==' ') c = c.substring(1,c.length);
			if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
		}
		return null;
	}
	function eraseCookie(name) {   
		document.cookie = name+'=; Max-Age=-99999999;';  
	}
    function logar(id){
	if(!getCookie('original')){
	   setCookie('original', <?php echo $_SESSION['id_usuario'] ?>, 1);	
	}
	$.get('controles/forcar-login.php?id_usuario=' + id, function(){
	   window.location.reload();
        });
    }
	function remover(id){
        window.location.href = 'controles/remover-teste.php?id_usuario=' + id;
    }
	function migrar(id){
        window.location.href = 'controles/migrar-usuario.php?id_usuario=' + id;
    }
    function verLogs(id){
        window.location.href = 'log.php?id_usuario=' + id;
    }
    if(window.mobilecheck()){
		$('#checkme').remove();
    }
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
<?php 
	require_once("comum.php"); 
	require_once("alerta.php");
?>
</html>
<?php 
} else {
header("Location: index.php");
die();
}
?>