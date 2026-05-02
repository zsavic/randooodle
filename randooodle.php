<?php

function randooodle(): int
{
    $input = trim(readline());
    if(!$input) {
        echo "Bitte gebe eine Zahl zwischen 1 und 100 (inklusive)!" . PHP_EOL;
        $input = randooodle();
    }

    $input = filter_var($input, FILTER_SANITIZE_NUMBER_INT);
    if(!$input) {
        echo "Bitte gebe eine Zahl zwischen 1 und 100 (inklusive)!" . PHP_EOL;
        $input = randooodle();
    }

    if($input < 1 || $input > 100) {
        echo "Bitte gebe eine Zahl zwischen 1 und 100 (inklusive)!" . PHP_EOL;
        $input = randooodle();
    }

    return $input;
}

echo "Ich denke an eine Zahl zwischen 1 und 100. Kannst du sie erraten? Was glaubst Du, an welche Zahl denke ich?" . PHP_EOL;
$num = rand(1, 100);

$runs = 1;
while(($input = randooodle()) !== $num) {
    if($input > $num) {
        echo "Die Zahl ist kleiner." . PHP_EOL;
    } else if($input < $num) {
        echo "Die Zahl ist größer." . PHP_EOL;
    }
    $runs++;
}

echo "Gratulation! Die Zahl " . $num . " ist korrekt!". PHP_EOL;
echo "Du hast ". $runs . " Versuche gebraucht!";
