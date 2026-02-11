<?php
session_start();
require_once("controles/usuarios.php");
require_once("controles/listas.php");
if (checarUsuario()) {
require_once("cabecalho.php");
$usuarios = listarUsuarios();
$listas = listarListas();
?>
<div id="conteudo-painel" class="container">

<h1 align="center">TUTORIAIS</h1>
			<!-- Inicio do aviso -->
				<center>
					<p style="padding:10px; background-color:#FFCC00; border:1px solid #FF6633;"><b>
						<span style=color:red><Font Face="Tahoma"><Font Size="2">Aguarde!</b></span><br>Tutorias estão sendo criados e adicionados em ordem de uso!</p></font>
				</center>
			<!-- Fim do aviso -->
			<h3 align="center">PASSO A PASSO</h3>
			<hr>
			<h5>1 - Adicionar Usuários</h5>
			<b>  1.1 - </b>	Abra a guia <b>Usuário</b>.<br>
			<b>  1.2 - </b>	Clique ou Pressione o botão <b>Adicionar,</b> [<b>+</b>] <br>
			<b>  1.3 - </b>	Preencha os dados de forma correta usando os nomes reais dos clientes. <br>
			<i>     Evite usar nomes com Rafael123 ou Teste123, os mesmo serão removidos do painel.</i> <br>
			<b>  1.4 - </b> Selecione a data de expiração, se for um teste, deixe em <b>1</b> use esta opção apenas depois que o cliente for ativado. <br>
			<b>  1.5 - </b> Selecione o tipo de lista que o cliente vai usar, Se for um teste, escolha uma das opções de teste. <br>
			<i>     É possivel incluír mais de uma lista para o cliente, porém será nescessário gerar dois links para ele!</i> <br>
			<b>  1.6 - </b> Adicione o Usuário/Cliente com o botão <b>"adicionar"</b>.<br>
			<b>  1.7 - </b> Para fazer alterações, basta usar o botão <b>editar</b>.
			
			<hr>
			<h5>2 - Obter Link</h5>
			<b>  1.1 - </b> Após o usúario ser devidamente criado. Acesse a guia <b>Listas</b>. <br>
			<b>  1.2 - </b> Acesse o menu de links usando o botão <b>Obter Link</b> com o ícone de corrente.<br>
			<b>  1.3 - </b> Selecione o usuário. Clique ou Pressione o botão <b>Obter</b>. <br>
			<b>  1.4 - </b> Link gerado! Clique ou Pressione o botão <b>Copiar</b> e enviar para seu cliente. <br>
			<i>     Se desejar, pode encurtar o link para facilitar o uso.</i>
			<hr>
			<h5>3 - Importar Lista</h5>
			<center>
			
            PROCURE PELO SEU ARQUIVO DE LISTA CONTENDO A EXTERSÃO .M3U
			
			
			</center>
			<hr>
			<h5>4 - Criação de lista</h5>
			<center>
			O SISTEMA SO RECONHECERAR LISTA COM NOMES NAS CATEGORIAS CANAIS FILMES E SERIES

			
			
			</center>
			<hr>
			<h5>5 - BACKUP</h5>
			<center>
			O SISTEMA POSSUI UM SISTEMA DE BACKUP DO BANCO DE DADOS

			
			
			</center>
			<hr>
			<h5>6 - API</h5>
			<center>
			O SISTEMA POSSUI UMA API PARA ULTILIZAÇÃO DO PLAY EM MODO XC

			
			
			</center>
			<hr>
			<h5>7 - GERAR LISTA M3U</h5>
			<center>
			O SISTEMA GERAR LISTA EM FORMATO M3U CRIPTOGRAFADO E COM A OPÇÃO DE BAIXAR A LISTA

			
			
			</center>
			<hr>
			<h5>8 - Perguntas Frequentes</h5>
			<center>
			
			
			
			<b> - Os Testes são de 24 Horas? </b> <br><i> Os testes estão com 24 horas por padrão, mas, você vendedor, é quem define o periodo de cada teste, basta ir no cadastro de seu úsuario e desativar o acesso.</i><br><br>
			<b> - Posso criar um Usuário só para testes e enviar para todos os clientes? </b> <br><i> Não, Você deva criar um usúario para cada pessoa. Mesmo que sejá apenas para teste! </i><br><br>
			<b> - Quantas pessoas podem usar cada lista? </b> <br><i> Cada link gerado suporta 1 dispositivos simultâneos por ip. </i><br><br>
			<b> - Depois do teste, como ativo um usuário? Tenho que criar outro? </b> <br><i> Não precisa criar outro. Basta trocar a lista no cadastro do usuário, gerar um novo link e enviar. </i><br><br>
			<b> - Posso usar a lista 30 dias como teste? </b> <br><i> Sim! Se o usuário comprar a lista não vai precisar enviar outra, nem editar depois. </i><br><br>
			<b> - Os testes e Listas, são desativados sozinhos? </b> <br><i> Ainda não, mas, em breve terá esta opção! </i><br><br>
			
        </div>

</body>


<?php require_once("comum.php");
require_once("alerta.php"); ?>
</html>
<?php 
} else {
    header("Location: index.php");
    die();
}
?>