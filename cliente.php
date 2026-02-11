<?php
session_start();
require_once("controles/usuarios.php");
require_once("controles/listas.php");
if (checarUsuario()) {
require_once("cabecalho.php");
$usuarios = listarUsuarios();
$listas = listarListas();
$buscar = ("SELECT * FROM usuario WHERE id_criador = ".$_SESSION['id_usuario']." AND dia = 31");
$resut = mysqli_query($conexao, $buscar);
$credito = mysqli_num_rows($resut);
$buscar = "SELECT * FROM usuario WHERE id_usuario = ".$_SESSION['id_usuario']."";
$resut = mysqli_query($conexao, $buscar);
while($usuario = mysqli_fetch_array($resut)){
$creditos = $credito;
$credito = $usuario['credito'];}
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
                    <?php if ($usuario['dia'] == 31){ ?>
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
										<li align="center"><a  class='btn btn-outline-secondary' onclick="editarConfirma('<?php echo $usuario['dia']; ?>', '<?=$usuario['id_usuario']?>','<?=$usuario['nome_usuario']?>','<?=$usuario['contato_usuario']?>','<?=$usuario['login_usuario']?>','<?=$usuario['estado_usuario']?>','<?=$usuario['admin']?>', '<?=$usuario['vendedor']?>', [<?php foreach (listasUsuario($usuario['id_usuario']) as $lista) echo $lista['id_lista'] .',' ?> ])" style="width: 100%;display: block;padding: 5px;top: -10px;"><i class="fas fa-user-edit"></i> Editar</a></li>
										<li align="center"><a  class='btn btn-outline-secondary' onclick="verLogs('<?=$usuario['id_usuario']?>')" style="width: 100%; display: block; padding: 5px"><i class="fas fa-clipboard-list"></i> Logs</a></li>
                                        <li align="center"><a  class='btn btn-outline-secondary' onclick="obterLink('<?=$usuario['id_usuario']?>','<?=$usuario['acesso']; ?>','<?=$usuario['login_usuario']; ?>','<?=$senha_link; ?>','<?=$id_lista;?>')" style="width: 100%; display: block; padding: 5px"><i class="fas fa-link"></i> Obter Lista</a></li>
                                        <li align="center"><a  class='btn btn-outline-secondary' onclick="renovarConfirma('<?=$usuario['id_usuario']?>','<?=$usuario['nome_usuario']; ?>')" style="width: 100%; display: block; padding: 5px"><i class="fas fa-infinity"></i> Renovar</a></li>
                                        <li align="center"><a  class='btn btn-outline-secondary' onclick="editarSenha('<?=$usuario['id_usuario']?>')" style="width: 100%; display: block; padding: 5px"><i class="fas fa-lock"></i> Editar Senha</a></li>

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
		  <?php if($_SESSION['admin']) { ?>
             <div class="h3 mt-5 row align-items-center justify-content-center">
             <i onclick="$('#cadastro').modal()" class="btn btn-outline-info text-dark fas fa-user-plus"></i>
          <?php } ?>
		  <?php if($_SESSION['vendedor']) { ?>
		  <?php if($creditos <= $credito){ ?>
            <div class="h3 mt-5 row align-items-center justify-content-center">
            <i onclick="$('#cadastro').modal()" class="btn btn-outline-info text-dark fas fa-user-plus"></i>
          <?php } ?>
          <?php } ?>
            </div>
        </div>
    </div>
  </main>
<!-- page-content" -->
</div>
<!-- Obter Link inicio -->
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
<!-- Editar Senha Inicio -->
<div class="modal fade" id="editar-senha" tabindex="-1" role="dialog" aria-labelledby="Cadastrar" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="TituloModalLongoExemplo">Editar Senha</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="editar-senha-form">
	    <input type="hidden" value="" id="id-cliente-editar-senha"/>
            <div class="container">
                <div id="ediatar-senha-sC">
                    <div id="editar-senha-divSenhaC" class="form-group">
                    <label>Senha:</label>
                    <input type="text" class="form-control" id="editar-nova-senha" placeholder="Senha" value="<?php echo rand(1,999999);?>">
                    <small class="form-text text-muted">Deixa gerar uma senha automático se não quiser colocar</small>
                </div>
                </div>
                <button type="button" onclick="trocarSenha()" class="btn btn-danger">Alterar</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- Editar Senha Fim-->
<?php if($_SESSION['admin']) { ?>
<!-- Cadastro Inicio -->
<div class="modal fade" id="cadastro" tabindex="-1" role="dialog" aria-labelledby="Cadastrar" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="TituloModalLongoExemplo">Adicionar Cliente</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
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
<?php if($_SESSION['admin']) { ?>
                <div class="form-group">
		               <label>Dia de Vencimento:</label>
                    <input type="number" min="1" max="12" class="form-control" name="dia" value="1">
                    <small class="form-text text-muted">Deixa 1 significa um mês se quiser colocar</small>
		       </div>
<?php } ?>
                <div class="form-group">
                    <label>Máximo de Conexão:</label>
                    <input type="number" min="0" class="form-control" name="conectado" value="1">
					<small class="form-text text-muted">Deixar gerar valor zero e como conexão ilimitada</small>
               </div>
                <div class="form-group" style="display: none">
                    <label>Administrador:</label>
                    <div class="ml-0 row">
                        <select value="0" id="adminC" class="selectpicker" title="Administrador" name="admin" required>
                            <option value="1">Sim</option>
                            <option value="0">Não</option>
                        </select>
                    </div>
                </div>
                <div class="form-group" style="display: none">
                    <label>Vendedor:</label>
                    <div class="ml-0 row">
                        <select value="0" id="vendedorC" class="selectpicker" title="Vendedor" name="vendedor" required>
                            <option value="1">Sim</option>
                            <option value="0">Não</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Listas:</label>
                    <div class="ml-0 row">
                        <select name="lista" class="selectpicker" title="Listas" multiple>
                <?php if ($listas) { 
                    foreach ($listas as $lista) {?>
                        <option value="<?=$lista['id_lista']?>"><?=$lista['nome_lista']?></option>
                    <?php  } 
                    } ?>
                        </select>
                    </div>
                </div>
                <button type="none" onclick="addForce()" class="btn btn-danger">Adicionar</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- Cadastro Fim-->
<?php } ?>
<?php if($_SESSION['vendedor']) { ?>
<?php if($creditos <= $credito){ ?>
<!-- Cadastro Inicio -->
<div class="modal fade" id="cadastro" tabindex="-1" role="dialog" aria-labelledby="Cadastrar" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="TituloModalLongoExemplo">Adicionar Cliente</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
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
			   <?php if($_SESSION['vendedor']) { ?>
                <div class="form-group">
		               <label>Dia de Vencimento:</label>
                    <input type="number" min="1" max="12" class="form-control" name="dia" value="1">
                    <small class="form-text text-muted">Deixa 1 significa um mês se quiser colocar</small>
		       </div>
			   <?php } ?>
			   <?php if($_SESSION['vendedor']) { ?>
                <div class="form-group" hidden>
                    <label></label>
                    <input type="number" class="form-control" name="conectado" value="1">
               </div>
			   <?php } ?>
                <div class="form-group">
                    <label>Nível:</label>
                    <div class="ml-0 row">
                        <select id="nivelC" class="selectpicker" title="Nível">
                            <?php if($_SESSION['vendedor']) { ?>
							<option value="admin" hidden></option>
                            <option value="vendedor" hidden></option>
							<option value="cliente">Cliente</option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="form-group" style="display: none">
                    <label>Administrador:</label>
                    <div class="ml-0 row">
                        <select value="0" id="adminC" class="selectpicker" title="Administrador" name="admin" required>
                            <option value="1">Sim</option>
                            <option value="0">Não</option>
                        </select>
                    </div>
                </div>
                <div class="form-group" style="display: none">
                    <label>Vendedor:</label>
                    <div class="ml-0 row">
                        <select value="0" id="vendedorC" class="selectpicker" title="Vendedor" name="vendedor" required>
                            <option value="1">Sim</option>
                            <option value="0">Não</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Listas:</label>
                    <div class="ml-0 row">
                        <select name="lista" class="selectpicker" title="Listas" multiple>
                <?php if ($listas) { 
                    foreach ($listas as $lista) {?>
                        <option value="<?=$lista['id_lista']?>"><?=$lista['nome_lista']?></option>
                    <?php  } 
                    } ?>
                        </select>
                    </div>
                </div>
                <button type="none" onclick="addForce()" class="btn btn-danger">Adicionar</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- Cadastro Fim-->
<?php } ?>
<?php } ?>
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
<!-- Renovar Inicio -->
<div class="modal fade" id="renovar" tabindex="-1" role="dialog" aria-labelledby="Cadastrar" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Renovar Cliente</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
          <div class="form-group">
             <label>Renovar por:</label>
             <input type="number" class="form-control" id="renovar-meses" placeholder="meses" min="1" max="12">
             <small class="form-text text-muted">Renovar por quantos meses</small>
          </div>
      </div>
      <div id="renovar-conteudo" class="modal-body"></div>
    </div>
  </div>
</div>
<!-- Renovar Fim-->
<?php if($_SESSION['admin']) { ?>
<!-- Edita Inicio -->
<div class="modal fade" id="editar" tabindex="-1" role="dialog" aria-labelledby="Cadastrar" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar Cliente</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="editar-form">
            <div class="container">
                <input type="hidden" id="idE" name="id">
                <div class="form-group">
                    <label>Nome:</label>
                    <input type="text" class="form-control" id="nomeE" name="nome" placeholder="Nome">
                </div>
                <div class="form-group">
                    <label>Login:</label>
                    <input type="text" class="form-control" id="loginE" name="login" placeholder="Login">
                    <small class="form-text text-muted">Único para cada usuário!</small>
                </div>
                <div id="s">
                <div id="divSenha" class="form-group">
                    <label>Senha:</label>
                    <input type="password" class="form-control" id="senhaE" name="senha" placeholder="Senha">
                    <small class="form-text text-muted">Deixa em branco se não quer trocar!</small>
                    </div>
                </div>
			   <?php if($_SESSION['admin']) { ?>
                <div class="form-group" id="ConectadoE" style="display: none;">
                    <label>Máximo de Conexão:</label>
                    <input type="number" min="0" class="form-control" id="conectado" name="conectado" value="1">
               </div>
              <?php } ?>
               <div class="form-group">
                    <label>Estado:</label>
                    <div class="ml-0 row">
                        <select id="estadoE" class="selectpicker" title="Estado" name="estado">
                            <option value="1">Ativo</option>
                            <option value="0">Desativado</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Nível:</label>
                    <div class="ml-0 row">
                        <select id="nivelE" class="selectpicker" title="Nível">
                            <?php if($_SESSION['admin']) { ?>
							<option value="admin" hidden></option>
                            <option value="vendedor" hidden></option>
							<option value="cliente">Cliente</option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="form-group" style="display: none">
                    <label>Administrador:</label>
                    <div class="ml-0 row">
                        <select id="adminE" class="selectpicker" title="Administrador" name="admin" required>
                            <option value="1">Sim</option>
                            <option value="0">Não</option>
                        </select>
                    </div>
                </div>
                <div class="form-group" style="display: none">
                    <label>Vendedor:</label>
                    <div class="ml-0 row">
                        <select id="vendedorE" class="selectpicker" title="Vendedor" name="vendedor" required>
                            <option value="1">Sim</option>
                            <option value="0">Não</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Listas:</label>
                    <div class="ml-0 row">
                        <select name="lista" class="selectpicker" title="Listas" multiple>
                <?php if ($listas) { 
                    foreach ($listas as $lista) {?>
                        <option value="<?=$lista['id_lista']?>"><?=$lista['nome_lista']?></option>
                    <?php  } 
                    } ?>
                        </select>
                    </div>
                </div>
                <button type="none" onclick="forceEdit()" class="btn btn-danger">Salvar</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- Edita Fim-->
<?php } ?>
<?php if($_SESSION['vendedor']) { ?>
<!-- Edita Inicio -->
<div class="modal fade" id="editar" tabindex="-1" role="dialog" aria-labelledby="Cadastrar" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar Cliente</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="editar-form">
            <div class="container">
                <input type="hidden" id="idE" name="id">
                <div class="form-group">
                    <label>Nome:</label>
                    <input type="text" class="form-control" id="nomeE" name="nome" placeholder="Nome">
                </div>
                <div class="form-group">
                    <label>Login:</label>
                    <input type="text" class="form-control" id="loginE" name="login" placeholder="Login">
                    <small class="form-text text-muted">Único para cada usuário!</small>
                </div>
                <div id="s">
                <div id="divSenha" class="form-group">
                    <label>Senha:</label>
                    <input type="password" class="form-control" id="senhaE" name="senha" placeholder="Senha">
                    <small class="form-text text-muted">Deixa em branco se não quer trocar!</small>
                    </div>
                </div>
			   <?php if($_SESSION['vendedor']) { ?>
                <div class="form-group" hidden>
                    <label></label>
                    <input type="number" class="form-control" id="conectado" name="conectado" value="1">
               </div>
              <?php } ?>
               <div class="form-group">
                    <label>Estado:</label>
                    <div class="ml-0 row">
                        <select id="estadoE" class="selectpicker" title="Estado" name="estado">
                            <option value="1">Ativo</option>
                            <option value="0">Desativado</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Nível:</label>
                    <div class="ml-0 row">
                        <select id="nivelE" class="selectpicker" title="Nível">
                            <?php if($_SESSION['vendedor']) { ?>
							<option value="admin" hidden></option>
                            <option value="vendedor" hidden></option>
							<option value="cliente">Cliente</option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="form-group" style="display: none">
                    <label>Administrador:</label>
                    <div class="ml-0 row">
                        <select id="adminE" class="selectpicker" title="Administrador" name="admin" required>
                            <option value="1">Sim</option>
                            <option value="0">Não</option>
                        </select>
                    </div>
                </div>
                <div class="form-group" style="display: none">
                    <label>Vendedor:</label>
                    <div class="ml-0 row">
                        <select id="vendedorE" class="selectpicker" title="Vendedor" name="vendedor" required>
                            <option value="1">Sim</option>
                            <option value="0">Não</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Listas:</label>
                    <div class="ml-0 row">
                        <select name="lista" class="selectpicker" title="Listas" multiple>
                <?php if ($listas) { 
                    foreach ($listas as $lista) {?>
                        <option value="<?=$lista['id_lista']?>"><?=$lista['nome_lista']?></option>
                    <?php  } 
                    } ?>
                        </select>
                    </div>
                </div>
                <button type="none" onclick="forceEdit()" class="btn btn-danger">Salvar</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- Edita Fim-->
<?php } ?>
</body>
<script>
    var clone = $("#divSenha").clone();
    var cloneC = $("#divSenhaC").clone();
    //$("#divSenhaC").remove();

    $("#cadastro").on('hidden.bs.modal', function (e) {
        if ($( "#adminC" ).val() != 1) {
            //$("#sC").empty();//DO_NOTHING
        }
    });

    $( "#adminC" ).change(function() {
        if ($( "#adminC" ).val() == 1) {
            $("#sC").append(cloneC);
        } else {
            $("#sC").empty();
        }
    });

    function editarConfirma(dia, id,nome,contato,login,estado,admin, vendedor, lista) {
	if(parseInt(dia) > 0){
	   $('#dia').val(parseInt(dia));
	} else {
	   $('#dia').val('');
	}
        $('#idE').val(id);
        $('#nomeE').val(nome);
        $('#nivelE').val(parseInt(vendedor) == 1 ? 'vendedor' : (parseInt(admin) == 1) ? 'admin' : 'cliente');
        setTimeout(() => {
            $('#nivelE').val(parseInt(vendedor) == 1 ? 'vendedor' : (parseInt(admin) == 1) ? 'admin' : 'cliente');
            $('*[data-id=nivelE]').text(parseInt(vendedor) == 1 ? 'vendedor' : (parseInt(admin) == 1) ? 'admin' : 'cliente');
        }, 500);
        $('#contatoE').val(contato);
        $('#loginE').val(login);
        $('#estadoE').val(estado);
        $('#estadoE').selectpicker('render');
        $('#adminE').val(admin);
        $('#adminE').selectpicker('render');
        if (parseInt(admin) == 0) {
	    console.log(parseInt(vendedor) !== 1);
	    if(parseInt(vendedor) !== 1){
		$('#exdiaE').show();
		$('#CreditoC').show();
		$('#ConectadoE').show();
	    } else {
		$('#exdiaE').hide();
		$('#CreditoE').hide();
		$('#ConectadoE').hide();
	    }
            //$('#divSenha').remove();
        } else if ($('#divSenha').length < 1) {
            $('#s').append(clone);
        }
        $('#listaE').val(lista);
        $('#listaE').selectpicker('render');
        $('#editar').modal();
    }

    function removerConfirma(id,nome) {
        $('#remover-conteudo').html('<div class="alert alert-danger" role="alert"><strong> Remover </strong>' + nome + '?</div><button onclick="remover(' + id + ')" type="submit" class="btn btn-danger float-right">Remover</button>');
        $('#remover').modal();
    }

    function remover(id){
        window.location.href = 'controles/remover-cliente.php?id_usuario=' + id;
    }
    function renovarConfirma(id,nome) {
        $('#renovar-conteudo').html('<button onclick="renovar(' + id + ')" type="button" class="btn btn-danger float-left">Renovar</button>');
        $('#renovar').modal();
    }

    function renovar(id){
	var renovarMeses = document.querySelector('#renovar-meses').value;
        window.location.href = 'controles/renovar-cliente.php?id_usuario=' + id + '&renovar_meses='+renovarMeses;
    }
    function obterLink(id,acesso,login,senha,id_lista) {
        $('#link-login').val(login);
	$('#link-senha').val(senha);
        $('#obter-link').modal();

	var url = window.location.href.replace('cliente.php','exibir.php');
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
    function editarSenha(id) {
        $('#id-cliente-editar-senha').val(id);
        $('#editar-senha').modal();
    }
    function trocarSenha(){
        var senha = $('#editar-nova-senha').val();
        var id_usuario = $('#id-cliente-editar-senha').val();
        window.location.href = 'controles/alterar-senha-cliente.php?id_usuario=' + id_usuario + '&senha='+senha;
    }

    var addForce = function(){
        $( "#cadastro-form" ).trigger('submit');
    };
    var added = false;
    $( "#cadastro-form" ).submit(function( event ) {
        if(!added){
            added = true;
            if($('#cadastro-form select[name="vendedor"]').val().trim() == ""){
                $('#cadastro-form select[name="vendedor"]').val(0);
            }
            if($('#cadastro-form select[name="admin"]').val().trim() == ""){
                $('#cadastro-form select[name="admin"]').val(0);
            }
            $.ajax({
                type: "POST",
                url: "controles/adicionar-cliente.php",
                data: $("#cadastro-form").serialize(),
                success: function(data) {
                    location.reload();
                },
                error: function(data) {
                  resultado(data.responseText);
                }
            });
        }
        event.preventDefault();
    });
    var eddited = false;
    var forceEdit = function(){
        $( "#editar-form" ).trigger('submit');
    }
    $( "#editar-form" ).submit(function( event ) {
        if(!eddited){
            eddited = true;
            if($('#editar-form select[name="vendedor"]').val().trim() == ""){
                $('#editar-form select[name="vendedor"]').val(0);
            }
            if($('#editar-form select[name="admin"]').val().trim() == ""){
                $('#editar-form select[name="admin"]').val(0);
            }
            $.ajax({
                type: "POST",
                url: "controles/editar-cliente.php",
                data: $("#editar-form").serialize(),
                success: function(data) {
                    location.reload();
                },
                error: function(data) {
                  resultado(data.responseText);
                }
            });
        }
        event.preventDefault();
    });
    <?php if($_SESSION['admin']) { ?>
	  $('#vendedorC').val(0);
      $('#adminC').val(1);
    <?php } ?>

    $('#nivelC').on('change', function(){
       var value = $(this).val();
       $('#sC').empty();
       if(value == 'vendedor'){
           $('#adminC').val(0);
           $('#vendedorC').val(1);
           $("#sC").append(cloneC);
	   $('#exdiaC').hide();
	   $('#ConectadoC').hide();
	   $('#CreditoC').val(1);
       } else if (value == 'admin'){
           $('#adminC').val(1);
           $('#vendedorC').val(0);
           $("#sC").append(cloneC);
	   $('#exdiaC').hide();
	   $('#ConectadoC').hide();
	   $('#CreditoC').val(0);
       } else {
           $('#adminC').val(0);
           $('#vendedorC').val(0);
	   $("#sC").append(cloneC);	   
	   $('#exdiaC').show();
	   $('#ConectadoC').show();
	   $('#CreditoC').val(0);
       }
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
    function verLogs(id){
        window.location.href = 'log.php?id_usuario=' + id;
    }
    $('#nivelE').on('change', function(){
       var value = $(this).val();
       if(value == 'vendedor'){
           $('#adminE').val(0);
           $('#vendedorE').val(1);
           $("#s").append(clone);
	   $('#exdiaE').hide();
	   $('#CreditoE').hide();
	   $('#ConectadoE').hide();
       } else if (value == 'admin') {
           $('#adminE').val(1);
           $('#vendedorE').val(0); 
           $("#s").append(clone);
	   $('#exdiaE').hide();
	   $('#CreditoE').hide();
	   $('#ConectadoE').hide();
       } else {
           $('#adminE').val(0);
           $('#vendedorE').val(0);
           $("#s").append(clone);
	   $('#exdiaE').show();
	   $('#CreditoE').show();
	   $('#ConectadoE').show();
       }
    });
    if(window.mobilecheck()){
	$('#checkme').remove();
    }
    $('.thead-light th:not(".nomecol")').remove();
</script>
<?php require_once("comum.php"); 
require_once("alerta.php");?>

</html>
<?php 
} else {
    header("Location: index.php");
    die();
}
?>
