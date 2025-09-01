<?php
header("Content-Type: text/html; charset=ISO-8859-1",true);

require_once("conecta.php");


$usuario=$_POST["txtUser"];
$senha=$_POST["txtSenha"];



$sql   =   mysqli_query($conexao, "
  SELECT A.id_usuario, A.nome_usuario FROM tbl_usuario A WHERE 
	A.usuario  =  '$usuario'AND A.senha   =  '$senha'") or die("ERRO NO COMANDO SQL");


$row   =  mysqli_num_rows($sql);


if($row == 0) 
    {
      echo "Usuario/Senha invalidos";
		}
else  
  { 
	
	  while($dados=mysqli_fetch_assoc($sql))
			{
				session_start();
				$_SESSION[id]    =  $dados['id_usuario'];
				$_SESSION[nome]  =  $dados['nome_usuario'];
				header("Location: ../menu.php");
			}
	
	
	
	
	/*  //PEGA OS DADOS
	 $id   =   mysqli_result($sql, 0, "ID_USUARIO");
	 $nome =   mysqli_result($sql, 0, "NOME_USUARIO");
	 
	 //INICIALIZA A SESS�O
	 session_start();
	 
	 //GRAVA AS VARI�VEIS NA SESS�O
	 $_SESSION[id]    =   $id;
	 $_SESSION[nome]  =   $nome;
	  */
	 //REDIRECIONA PARA A P�GINA QUE VAI EXIBIR OS PRODUTOS
	 //Header("Location: menu.php");
  }//FECHA ELSE
	
	
	function mysqli_result($result, $row, $field) 
	  {
      $result->data_seek($row);

      // for no table prefix just go ahead and fetch assoc
      if ( strstr($field, ".") === false ) 
			 {
         // Fetch result array
         $data = $result->fetch_assoc();
         return $data[$field];
        }
 
       // workaround for assoc use and overwriting fieldnames like "a.timestamp" and "b.timestamp"
       list($tablename,$fieldname) = explode(".",$field);
       $resultData = $result->fetch_array(MYSQLI_NUM);

       foreach( $result->fetch_fields() as $index => $fieldData ) {

        if ( $fieldData->table == $tablename && $fieldData->name == $fieldname ) {
            return $resultData[$index];
        }
    }

    return false;
 }
?>
