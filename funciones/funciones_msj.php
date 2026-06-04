<?php
function mensaje($imagen,$mensaje){
switch($imagen)
{
case 'info':	{$color = "#00529B"; $fondo = "#BDE5F8";} break;
case 'exito':	{$color = "#4F8A10"; $fondo = "#DFF2BF";} break;
case 'alerta':	{$color = "#9F6000"; $fondo = "#FEEFB3";} break;
case 'error':	{$color = "#D8000C"; $fondo = "#FFBABA";} break;
}

echo "
<div id='mensaje'>
<table name='tabla' height='100px' width='500px'  style='border-radius: 0px 0px 0px 0px; border: 1px solid ".$color."' bgcolor='".$fondo."' align='center'>
  <tr>
    <td width='100px' align='center'><img src='../images/mensajes/".$imagen.".png'></td>
	<td align='center'><p><br><font color='".$color."'><strong>$mensaje</strong></font><br><br></p></td>
	<td width='40px' align='center'></td>
  </tr>
</table>
</div><br>";

}
?>
