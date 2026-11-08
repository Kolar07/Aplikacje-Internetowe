<!DOCTYPE HTML>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="pl" lang="pl">
<head>
    <meta charset="utf-8" />
    <title>Kalkulator Kredytowy</title>
    <link rel="stylesheet" href="http://yui.yahooapis.com/pure/0.6.0/pure-min.css">
</head>
<body>

<div style="width:90%; margin: 2em auto;">
    <a href="<?php print(_APP_URL); ?>/app/inna_chroniona.php" class="pure-button">Kolejna chroniona strona</a>
    <a href="<?php print(_APP_URL); ?>/app/security/logout.php" class="pure-button pure-button-active">Wyloguj (zalogowano jako: <?php echo htmlspecialchars($role); ?>)</a>
</div>

<div style="width:90%; margin: 2em auto;">

<form action="<?php print(_APP_URL); ?>/app/calc.php" method="post" class="pure-form pure-form-stacked">
    <legend>Kalkulator Kredytowy</legend>
    <fieldset>
        <label for="id_amount">Kwota kredytu (zł): </label>
        <input id="id_amount" type="text" name="amount" value="<?php out($amount); ?>" />

        <label for="id_years">Na ile lat: </label>
        <input id="id_years" type="text" name="years" value="<?php out($years); ?>" />

        <label for="id_rate">Oprocentowanie roczne (%): </label>
        <input id="id_rate" type="text" name="rate" value="<?php out($rate); ?>" />
    </fieldset>

    <input type="submit" value="Oblicz ratę" class="pure-button pure-button-primary" />
</form>

<?php
if (isset($messages) && count($messages) > 0) {
    echo '<ol style="margin-top: 1em; padding: 1em 1em 1em 2em; border-radius: 0.5em; background-color: #f88; width:25em;">';
    foreach ($messages as $msg) {
        echo '<li>' . htmlspecialchars($msg) . '</li>';
    }
    echo '</ol>';
}
?>

<?php if (isset($result)): ?>
<div style="margin-top: 1em; padding: 1em; border-radius: 0.5em; background-color: #7f7; width:25em;">
    <strong>Miesięczna rata:</strong> <?php echo number_format($result, 2, ',', ' '); ?> zł
</div>
<?php endif; ?>

</div>

</body>
</html>