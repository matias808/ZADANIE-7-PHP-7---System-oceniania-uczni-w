<?php

$uczniowie = [
    ["imie" => "Adam", "punkty" => 85],
    ["imie" => "Kasia", "punkty" => 92],
    ["imie" => "Marek", "punkty" => 48],
    ["imie" => "Ola", "punkty" => 67],
    ["imie" => "Tomek", "punkty" => 35]
];

$nl = (PHP_SAPI === 'cli') ? PHP_EOL : "<br>";

function obliczProcent($punkty, $maxPunkty = 100)
{
    if ($maxPunkty <= 0) {
        return 0;
    }
    return ($punkty / $maxPunkty) * 100;
}

function przyznajOcene($punkty)
{
    if ($punkty >= 90 && $punkty <= 100) {
        return 5;
    } elseif ($punkty >= 80 && $punkty <= 89) {
        return 4;
    } elseif ($punkty >= 60 && $punkty <= 79) {
        return 3;
    } elseif ($punkty >= 40 && $punkty <= 59) {
        return 2;
    } else {
        return 1;
    }
}

function czyZdal($punkty)
{
    return $punkty >= 40;
}

$zdali = [];
$nieZdali = [];

echo "RAPORT WYNIKÓW TESTU INFORMATYCZNEGO" . $nl . $nl;

foreach ($uczniowie as $uczen) {
    $imie = $uczen["imie"];
    $punkty = $uczen["punkty"];
    $procent = obliczProcent($punkty);
    $ocena = przyznajOcene($punkty);
    $zaliczony = czyZdal($punkty);

    if ($zaliczony) {
        $zdali[] = $imie;
        $status = "ZALICZONY";
    } else {
        $nieZdali[] = $imie;
        $status = "NIEZALICZONY";
    }

    echo $imie . $nl;
    echo "Punkty: " . $punkty . $nl;
    echo "Procent: " . $procent . "%" . $nl;
    echo "Ocena: " . $ocena . $nl;
    echo "Status: " . $status . $nl . $nl;
}

$liczbaUczniow = count($uczniowie);
$sumaPunktow = 0;

for ($i = 0; $i < $liczbaUczniow; $i++) {
    $sumaPunktow += $uczniowie[$i]["punkty"];
}

$sredniaPunktow = ($liczbaUczniow > 0) ? ($sumaPunktow / $liczbaUczniow) : 0;

switch (true) {
    case ($sredniaPunktow < 40):
        $komentarz = "Bardzo słaby wynik klasy";
        break;
    case ($sredniaPunktow >= 40 && $sredniaPunktow < 60):
        $komentarz = "Wynik klasy jest niezadowalający";
        break;
    case ($sredniaPunktow >= 60 && $sredniaPunktow < 80):
        $komentarz = "Dobry wynik klasy";
        break;
    default:
        $komentarz = "Bardzo dobry wynik klasy";
        break;
}

$liczbaZdanych = count($zdali);
$liczbaNieZdanych = count($nieZdali);
$listaNieZdanych = !empty($nieZdali) ? implode(", ", $nieZdali) : "brak";

echo "--------------------------------" . $nl;
echo "PODSUMOWANIE KLASY" . $nl . $nl;
echo "Liczba uczniów: " . $liczbaUczniow . $nl;
echo "Suma punktów: " . $sumaPunktow . $nl;
echo "Średnia punktów: " . $sredniaPunktow . $nl . $nl;
echo "Zaliczyło: " . $liczbaZdanych . $nl;
echo "Nie zaliczyło: " . $liczbaNieZdanych . $nl;
echo "Nie zaliczyli: " . $listaNieZdanych . $nl . $nl;
echo "Komentarz: " . $komentarz . $nl;
