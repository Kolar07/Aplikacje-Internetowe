<!DOCTYPE HTML>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="pl" lang="pl">

<head>
    <meta charset="utf-8" />
    <title>Hello World | Amelia framework</title>
</head>

<body>


    {if not $msgs->isEmpty()}
        <ul>
            {foreach $msgs->getMessages() as $msg}
                <li>{$msg->text}</li>
            {/foreach}
        </ul>
    {/if}

    <table cellpadding="5">
        {foreach $lista as $wiersz}
            <tr>
                <td>{$wiersz["imie"]}</td>
                <td>{$wiersz["nazwisko"]}</td>
            </tr>
        {/foreach}
    </table>

</body>

</html>