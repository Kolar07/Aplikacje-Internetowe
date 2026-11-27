<?php
/* Smarty version 5.4.5, created on 2026-11-14 18:36:38
  from 'file:Hello.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.4.5',
  'unifunc' => 'content_6af89c268a4530_57786784',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'aa2d760a15912d32816efa6de2eca2a70c9f1023' => 
    array (
      0 => 'Hello.tpl',
      1 => 1794677781,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6af89c268a4530_57786784 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'D:\\XAMPP\\htdocs\\dbtest\\app\\views';
?><!DOCTYPE HTML>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="pl" lang="pl">

<head>
	<meta charset="utf-8"/>
	<title>Hello World | Amelia framework</title>
</head>

<body>
    
    
    <?php if (!$_smarty_tpl->getValue('msgs')->isEmpty()) {?>
        <ul>
        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('msgs')->getMessages(), 'msg');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('msg')->value) {
$foreach0DoElse = false;
?>
            <li><?php echo $_smarty_tpl->getValue('msg')->text;?>
</li>
        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
        </ul>
    <?php }?>

<table cellpadding="5">
<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('lista'), 'wiersz');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('wiersz')->value) {
$foreach1DoElse = false;
?>
<tr>
  <td><?php echo $_smarty_tpl->getValue('wiersz')["imie"];?>
</td>
  <td><?php echo $_smarty_tpl->getValue('wiersz')["nazwisko"];?>
</td>
</tr>
<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
</table>

</body>

</html><?php }
}
