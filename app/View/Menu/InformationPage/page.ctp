<table width="950" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="10"></td>
  </tr>
  <tr>
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td width="300" align="center" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td height="225"><span style="background-color:#F7C200"><a href="index.html"><img src="<?php echo FRONTASSETS;?>images/logo-inner.jpg" alt="" width="300" height="225" border="0" /></a></span></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td>
            	
            	<?php echo $this->element('front_slider/front_sidebar'); ?>

            </td>
          </tr>
        </table>          </td>
        <td width="30">&nbsp;</td>
        <td width="620" align="left" valign="top">

        	<table width="583" border="0" align="left" cellpadding="0" cellspacing="0">
          <tr>
            <td height="35" align="center" valign="middle" style="background-color:#383431">

            	<?php echo $this->element('front_menu/front_menu'); ?>

        </td>
          </tr>
          <tr>
            <td height="10" align="left" valign="top"></td>
          </tr>
          <tr>
            <td height="180" align="left" valign="top">

            	<?php if (isset($result['InformationPage']['image']) && !empty($result['InformationPage']['image'])): ?>
            		<img src="<?php echo FILES_URL.$result['InformationPage']['image'];?>" width="583" height="180" />	
            	<?php endif ?>
            	


            </td>
          </tr>
          <tr>
            <td align="left" valign="top">&nbsp;</td>
          </tr>
          <tr>
            <td align="left" valign="top" class="title"><?php echo $result['InformationPage']['title'];?></td>
          </tr>
          <tr>
            <td align="left" valign="top">&nbsp;</td>
          </tr>
          <tr>
            <td align="left" valign="top" class="justy">


            	<?php echo $result['InformationPage']['description']; ?>
              </td>
          </tr>
        </table>
          </td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="20" style="background-color:#383431">&nbsp;</td>
  </tr>
  <tr>
    <td style="background-color:#383431">


<?php echo $this->element('front_footer/front_footer'); ?>

</td>
  </tr>
  <tr>
    <td>

<?php echo $this->element('front_footer/front_copyright'); ?>

   

</td>
  </tr>
</table>


<?php echo $this->element('front_slider/right_sidebar'); ?>



