<?php
/* Smarty version 5.4.5, created on 2026-11-27 13:38:42
  from 'file:LoginView.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.4.5',
  'unifunc' => 'content_6b0979d2871c58_84202034',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'db86343bb4ec3f2ee1c33c6d2a884b91e52dc92e' => 
    array (
      0 => 'LoginView.tpl',
      1 => 1795783071,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6b0979d2871c58_84202034 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'D:\\XAMPP\\htdocs\\dbtest\\app\\views';
?><!DOCTYPE HTML>
<html lang="pl">
<head>
    <meta charset="utf-8" />
    <title>Logowanie - Amelia</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/purecss@3.0.0/build/pure-min.css">
</head>
<body style="width:90%; margin: 2em auto;">

<form action="<?php echo $_smarty_tpl->getValue('conf')->action_url;?>
login" method="post" class="pure-form pure-form-stacked">
    <legend>Logowanie do systemu</legend>
    <fieldset>
        <label for="id_login">Login: </label>
        <input id="id_login" type="text" name="login" value="<?php echo (($tmp = $_smarty_tpl->getValue('form')->login ?? null)===null||$tmp==='' ? '' ?? null : $tmp);?>
" />
        <label for="id_pass">Hasło: </label>
        <input id="id_pass" type="password" name="pass" />
    </fieldset>
    <input type="submit" value="Zaloguj" class="pure-button pure-button-primary" />
</form>

<?php if ($_smarty_tpl->getValue('msgs')->isError()) {?>
    <ol style="padding: 1em 2em; border-radius: 5px; background-color: #f88; width:300px;">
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

</body>
</html><?php }
}
