<h1>Функции строк</h1>
<h2>Задание 1</h2>
<?php
$str = "Привет (секретный текст) мир!";
echo "$str <br>";

$start = mb_strpos($str, '(') + 1;
$end = mb_strpos($str, ')');
$result = mb_substr($str, $start, $end - $start);

echo $result;
?>
<h2>Задание 2</h2>
<?php
$str = "Сегодня на улице отличная погода.";
echo "$str<br>";

$cleanStr = trim($str, " ."); // Убираем пробелы и точку по краям
$words = explode(" ", $cleanStr); // Разбиваем на слова

echo count($words);
?>
<h2>Задание 3</h2>
<?php
$str = "шалаш дом окно казак яблоко";
$words = explode(" ", $str);
echo "$str<br>";

foreach ($words as $word) {
    $lower = mb_strtolower($word);
    $first = mb_substr($lower, 0, 1);
    $last = mb_substr($lower, -1);
    
    if ($first === $last && mb_strlen($word) > 1) {
        echo $word . "<br>"; 
    }
}
echo str_word_count($str, 0);
?>
<h2>Задание 4</h2>
<?php
$str = "programming";
echo "$str<br>";

// Режим 3 возвращает строку со всеми уникальными символами
$uniqueStr = count_chars($str, 3); 

echo "Количество: " . strlen($uniqueStr) . "<br>";
echo "Символы: " . $uniqueStr;  
?>
<h2>Задание 5</h2>
<?php
$str = "Rocket and truck";
$lower = strtolower($str);
echo "$str<br>";

$countR = substr_count($lower, 'r');
$countK = substr_count($lower, 'k');
$countT = substr_count($lower, 't');

echo "r: $countR, k: $countK, t: $countT";
?>
<h2>Задание 6</h2>
<?php
$str = "Я изучаю язык программирования PHP";
$words = explode(" ", $str);
echo "$str<br>";

// Берем длину первого слова как начальную точку для сравнения
$minLen = mb_strlen($words[0]);
$maxLen = mb_strlen($words[0]);

foreach ($words as $word) {
    $len = mb_strlen($word);
    
    if ($len < $minLen) {
        $minLen = $len;
    }
    
    elseif ($len > $maxLen) {
        $maxLen = $len;
    }
}

echo "Самое короткое: " . $minLen . "<br>"; // Выведет: 1
echo "Самое длинное: " . $maxLen;
?>
<h2>Задание 7</h2>
<?php
$str = "банааан и ананаааас";
echo "$str<br>";

$currentCount = 0; // Текущая цепочка букв 'а'
$maxCount = 0;     // Самая длинная цепочка

foreach (mb_str_split($str) as $char) {
    if ($char === 'а') {
        $currentCount++;
        
        if ($currentCount > $maxCount) {
            $maxCount = $currentCount;
        }
    } else {
        $currentCount = 0;
    }
}

echo "Самая длинная цепочка 'а' - $maxCount символа подряд";
?>
<h2>Задание 8</h2>
<?php
$str = "Привет (секретный текст) мир!";
echo "$str <br>";

$start = mb_strpos($str, '(');
$end = mb_strpos($str, ')');
$arStr = mb_str_split($str);

foreach ($arStr as $index => $char) {
    if($index >= $start && $index <= $end){
        $char = "";
    }
    echo $char;
}
?>
<h2>Задание 9</h2>
<?php
$alf = ['в','о','т','а','р','г'];
print_r($alf);
$word = "автор";
echo "<br>$word";
$length = mb_strlen($word);
$localLenght = 0;
$letters = mb_str_split($word);
foreach($alf as $letter){
    foreach($letters as $letr){
        if($letter == $letr){
            $localLenght++;
            continue;
        }
    }
    if($localLenght == $length){
        echo "<br>Алфавита хватает для составления слова";
        break;
    }
}
?>