<?php require_once dirname(__FILE__) . '/../config.php'; ?>
<!DOCTYPE HTML>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="pl" lang="pl">
<head>
    <meta charset="utf-8" />
    <title>Kalkulator Kredytowy</title>
</head>
<body>

<h2>Kalkulator Kredytowy</h2>

<form action="<?php echo _APP_URL; ?>/app/calc.php" method="post">
    <label for="id_amount">Kwota kredytu (zł): </label><br />
    <input id="id_amount" type="text" name="amount" value="<?php echo isset($amount) ? htmlspecialchars($amount) : ''; ?>" /><br /><br />

    <label for="id_years">Na ile lat: </label><br />
    <input id="id_years" type="text" name="years" value="<?php echo isset($years) ? htmlspecialchars($years) : ''; ?>" /><br /><br />

    <label for="id_rate">Oprocentowanie roczne (%): </label><br />
    <input id="id_rate" type="text" name="rate" value="<?php echo isset($rate) ? htmlspecialchars($rate) : ''; ?>" /><br /><br />

    <input type="submit" value="Oblicz ratę" />
</form>

<?php
if (isset($messages) && count($messages) > 0) {
    echo '<ol style="margin-top: 20px; padding: 10px 10px 10px 30px; border-radius: 5px; background-color: #f88; width: 320px;">';
    foreach ($messages as $msg) {
        echo '<li>' . htmlspecialchars($msg) . '</li>';
    }
    echo '</ol>';
}
?>

<?php if (isset($result)): ?>
<div style="margin-top: 20px; padding: 10px; border-radius: 5px; background-color: #7f7; width: 320px;">
    <strong>Miesięczna rata:</strong> <?php echo number_format($result, 2, ',', ' '); ?> zł
</div>
<?php endif; ?>

</body>
</html>