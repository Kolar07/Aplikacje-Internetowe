<?php
/* Smarty version 5.4.5, created on 2026-11-27 13:38:48
  from 'file:CalcView.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.4.5',
  'unifunc' => 'content_6b0979d833b355_08889276',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '2d445e3bc91353201c9f8dd0e978d50591b219f2' => 
    array (
      0 => 'CalcView.tpl',
      1 => 1795783070,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6b0979d833b355_08889276 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'D:\\XAMPP\\htdocs\\dbtest\\app\\views';
?><!DOCTYPE HTML>
<html lang="pl">
<head>
    <meta charset="utf-8" />
    <title>Kalkulator Kredytowy - Amelia</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/purecss@3.0.0/build/pure-min.css">
</head>
<body style="width:90%; margin: 2em auto;">

<div>
    <a href="<?php echo $_smarty_tpl->getValue('conf')->action_url;?>
logout" class="pure-button pure-button-active">
        Wyloguj (Rola: <?php if ($_smarty_tpl->getValue('isAdmin')) {?>admin<?php } else { ?>user<?php }?>)
    </a>
</div>

<form action="<?php echo $_smarty_tpl->getValue('conf')->action_url;?>
calcCompute" method="post" class="pure-form pure-form-stacked" style="margin-top: 2em;">
    <legend>Kalkulator Kredytowy</legend>
    <fieldset>
        <label for="id_amount">Kwota kredytu (zł): </label>
        <input id="id_amount" type="text" name="amount" value="<?php echo (($tmp = $_smarty_tpl->getValue('form')->amount ?? null)===null||$tmp==='' ? '' ?? null : $tmp);?>
" />

        <label for="id_years">Na ile lat: </label>
        <input id="id_years" type="text" name="years" value="<?php echo (($tmp = $_smarty_tpl->getValue('form')->years ?? null)===null||$tmp==='' ? '' ?? null : $tmp);?>
" />

        <label for="id_rate">Oprocentowanie roczne (%): </label>
        <input id="id_rate" type="text" name="rate" value="<?php echo (($tmp = $_smarty_tpl->getValue('form')->rate ?? null)===null||$tmp==='' ? '' ?? null : $tmp);?>
" />
    </fieldset>
    <input type="submit" value="Oblicz i zapisz" class="pure-button pure-button-primary" />
</form>

<?php if ($_smarty_tpl->getValue('msgs')->isError()) {?>
    <ol style="margin-top: 1em; padding: 1em 2em; border-radius: 0.5em; background-color: #f88; width:25em;">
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
    </ol>
<?php }?>

<?php if ((true && ($_smarty_tpl->hasVariable('result') && null !== ($_smarty_tpl->getValue('result') ?? null)))) {?>
<div style="margin-top: 1em; padding: 1em; border-radius: 0.5em; background-color: #7f7; width:25em;">
    <strong>Miesięczna rata:</strong> <?php echo $_smarty_tpl->getSmarty()->getModifierCallback('number_format')($_smarty_tpl->getValue('result'),2,","," ");?>
 zł
</div>
<?php }?>

<h3>Historia obliczeń w bazie danych:</h3>
<table class="pure-table pure-table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Kwota</th>
            <th>Lata</th>
            <th>Oprocentowanie</th>
            <th>Rata</th>
            <th>Rola</th>
            <th>Data</th>
        </tr>
    </thead>
    <tbody>
    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('rekordy'), 'r');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('r')->value) {
$foreach1DoElse = false;
?>
        <tr>
            <td><?php echo $_smarty_tpl->getValue('r')['id'];?>
</td>
            <td><?php echo $_smarty_tpl->getValue('r')['kwota'];?>
 zł</td>
            <td><?php echo $_smarty_tpl->getValue('r')['lata'];?>
</td>
            <td><?php echo $_smarty_tpl->getValue('r')['oprocentowanie'];?>
%</td>
            <td><strong><?php echo $_smarty_tpl->getValue('r')['rata'];?>
 zł</strong></td>
            <td><?php echo $_smarty_tpl->getValue('r')['rola'];?>
</td>
            <td><?php echo $_smarty_tpl->getValue('r')['data_utworzenia'];?>
</td>
        </tr>
    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
    </tbody>
</table>

</body>
</html><?php }
}
