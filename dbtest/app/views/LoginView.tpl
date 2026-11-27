<!DOCTYPE HTML>
<html lang="pl">
<head>
    <meta charset="utf-8" />
    <title>Logowanie - Amelia</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/purecss@3.0.0/build/pure-min.css">
</head>
<body style="width:90%; margin: 2em auto;">

<form action="{$conf->action_url}login" method="post" class="pure-form pure-form-stacked">
    <legend>Logowanie do systemu</legend>
    <fieldset>
        <label for="id_login">Login: </label>
        <input id="id_login" type="text" name="login" value="{$form->login|default:''}" />
        <label for="id_pass">Hasło: </label>
        <input id="id_pass" type="password" name="pass" />
    </fieldset>
    <input type="submit" value="Zaloguj" class="pure-button pure-button-primary" />
</form>

{if $msgs->isError()}
    <ol style="padding: 1em 2em; border-radius: 5px; background-color: #f88; width:300px;">
    {foreach $msgs->getMessages() as $msg}
        <li>{$msg->text}</li>
    {/foreach}
    </ol>
{/if}

</body>
</html>