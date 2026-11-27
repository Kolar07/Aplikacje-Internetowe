<!DOCTYPE HTML>
<html lang="pl">
<head>
    <meta charset="utf-8" />
    <title>Kalkulator Kredytowy - Amelia</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/purecss@3.0.0/build/pure-min.css">
</head>
<body style="width:90%; margin: 2em auto;">

<div>
    <a href="{$conf->action_url}logout" class="pure-button pure-button-active">
        Wyloguj (Rola: {if $isAdmin}admin{else}user{/if})
    </a>
</div>

<form action="{$conf->action_url}calcCompute" method="post" class="pure-form pure-form-stacked" style="margin-top: 2em;">
    <legend>Kalkulator Kredytowy</legend>
    <fieldset>
        <label for="id_amount">Kwota kredytu (zł): </label>
        <input id="id_amount" type="text" name="amount" value="{$form->amount|default:''}" />

        <label for="id_years">Na ile lat: </label>
        <input id="id_years" type="text" name="years" value="{$form->years|default:''}" />

        <label for="id_rate">Oprocentowanie roczne (%): </label>
        <input id="id_rate" type="text" name="rate" value="{$form->rate|default:''}" />
    </fieldset>
    <input type="submit" value="Oblicz i zapisz" class="pure-button pure-button-primary" />
</form>

{if $msgs->isError()}
    <ol style="margin-top: 1em; padding: 1em 2em; border-radius: 0.5em; background-color: #f88; width:25em;">
    {foreach $msgs->getMessages() as $msg}
        <li>{$msg->text}</li>
    {/foreach}
    </ol>
{/if}

{if isset($result)}
<div style="margin-top: 1em; padding: 1em; border-radius: 0.5em; background-color: #7f7; width:25em;">
    <strong>Miesięczna rata:</strong> {$result|number_format:2:",":" "} zł
</div>
{/if}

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
    {foreach $rekordy as $r}
        <tr>
            <td>{$r['id']}</td>
            <td>{$r['kwota']} zł</td>
            <td>{$r['lata']}</td>
            <td>{$r['oprocentowanie']}%</td>
            <td><strong>{$r['rata']} zł</strong></td>
            <td>{$r['rola']}</td>
            <td>{$r['data_utworzenia']}</td>
        </tr>
    {/foreach}
    </tbody>
</table>

</body>
</html>