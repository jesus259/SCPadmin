<?php
include("../login/logueado.php");
include("../funciones/funciones.php");
?>

<html>
<head>
<link href="../main/estilo.php" rel="stylesheet" type="text/css">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<body>
<table width="100%" height="100%">
  <tr>
    <td width="91%" align="center">
      <p>&nbsp;</p>
      <p>&nbsp;</p>
      <table width="80%">
        <tr>
          <td colspan="2" align="center" height="200px"><p><strong><font size="7">Bienvenido<br>
          SCP-Kune</font></strong></p></td>
        </tr>
        <tr>
          <td align="center" width="50%"><img src="../entidad/logo_izq.jpg" height="150"/></td>
          <td align="center" width="50%"><img src="../entidad/logo_der.jpg" height="150"/></td>
        </tr>
        <tr>
          <td colspan="2" align="center" height="150px"><p><strong><font size="4">Sistema para Administración
          del Presupuesto de la<br>
          <?php echo sistema('razon_social') ?></font></strong></p>
          <p>&nbsp;</p></td>
        </tr>
      </table>
      <p><strong><font size="4"></font></strong></p></td>
    <td width="50px" align="center" valign="top">
    
    <table width="100%" height="100%" 
     bgcolor="<?php echo $_SESSION[$bd_base.'_color_medio'] ?>" style="border-spacing: 5px; border-radius: 10px; color:#999;">
      <tr>
        <td align="center" bgcolor="#FFFFFF" style="border-radius: 10px"><p>
        <a href="../mod_movimientos/lis_movimientos.php">
        <img src="../images/iconos/ico_auxiliares.png" height="60"></a><br>
        <?php echo mysqli_num_rows(mysqli_query($bd,"SELECT * FROM movimientos"))." Movimientos"; ?></td>
      </tr>
      <tr>
        <td align="center" bgcolor="#FFFFFF" style="border-radius: 10px"><p>
          <a href="../mod_partidas/balance.php"><img src="../images/sugerencias.png" height="60"></a><br>
          <?php echo mysqli_num_rows(mysqli_query($bd,"SELECT * FROM partidas"))." Partidas"; ?></td>
      </tr>
      <tr>
        <td align="center" bgcolor="#FFFFFF" style="border-radius: 10px"><p>
        <a href="../mod_beneficiarios/lis_emp.php">
        <img src="../images/usuario.jpg" height="60"></a><br>
        <?php echo mysqli_num_rows(mysqli_query($bd,"SELECT * FROM beneficiarios WHERE tipo = 'EMPLEADO' AND estado = 'ACTIVO'"))." Empleados Activos"; ?></td>
      </tr>
      <tr>
        <td align="center" bgcolor="#FFFFFF" style="border-radius: 10px"><p>
        <a href="../mod_beneficiarios/lis_ben.php">
        <img src="../images/usuario.jpg" height="60"></a><br>
        <?php echo mysqli_num_rows(mysqli_query($bd,"SELECT * FROM beneficiarios WHERE tipo <> 'EMPLEADO'"))." Beneficiarios"; ?></td>
      </tr>
      <tr>
        <td align="center" bgcolor="#FFFFFF" style="border-radius: 10px"><p>
        <a href="../mod_departamentos/lis_departamentos.php">
        <img src="../images/noticias.png" height="60"></a><br>
        <?php echo mysqli_num_rows(mysqli_query($bd,"SELECT * FROM departamentos"))." Departamentos"; ?></td>
      </tr>
      <tr>
        <td align="center" bgcolor="#FFFFFF" style="border-radius: 10px"><p>
        <a href="../mod_beneficiarios/lis_ben.php">
        <img src="../images/usuario.png" height="60"></a><br>
        <?php echo mysqli_num_rows(mysqli_query($conf,"SELECT * FROM usuarios"))." Usuarios"; ?></td>
      </tr>
    </table></td>
  </tr>
</table>
          
</body>
</head>
</html>