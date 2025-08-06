<?php
$file = 'results.txt';
$languages = ["C++", "PHP", "Java"];
$votes = array_fill_keys($languages, 0);


if (file_exists($file)) {
    $lines = file($file, FILE_IGNORE_NEW_LINES);
    foreach ($lines as $line) {
        list($lang, $count) = explode(":", $line);
        $votes[$lang] = (int)$count;
    }
}

if (isset($_POST['language']) && isset($votes[$_POST['language']])) {
    $votes[$_POST['language']]++;
}


$fp = fopen($file, 'w');
foreach ($votes as $lang => $count) {
    fwrite($fp, "$lang:$count\n");
}
fclose($fp);


echo "<h2>Результати голосування:</h2><ul>";
foreach ($votes as $lang => $count) {
    echo "<li>$lang: $count</li>";
}
echo "</ul><a href='vote.html'>Назад</a>";
?>
