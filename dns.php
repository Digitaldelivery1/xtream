<?php
session_start();
require_once("cabecalho.php");
if($_SESSION['admin']){

}
?>.

<?php

$ip = $_SERVER['REMOTE_ADDR'];
$port = $_SERVER['REMOTE_PORT'];

?>

<center><img src="img/logo.png"></center>
     
                        <center><label>Link da sua api:</label></center>
						
                    <input type="text" class="form-control" id="copiardns1" readonly name="api" value="<?php echo "http://" . $_SERVER['SERVER_NAME'] ?>/api.php" required autofocus>
                    <center><small class="form-text text-muted"><b>Pegue aqui o link da sua API</b></small></center>
					
					<br>
					<center><b>IP</b><small class="form-text text-muted"><?php echo $ip?></small></center>
					<br>
					<center><b>PORTA</b><small class="form-text text-muted "> <?php echo $port?></small></center>
					
					<br>
					<center><button type="button" class="btn btn-danger" onclick="copiar1()">Copiar</button><center>
					
					
					
					
					
					<script>
					
					function copiar1() {
        $('#copiardns1').select();
        document.execCommand("copy");
    }
	
	
	
	</script>
                    
                             
    
	                