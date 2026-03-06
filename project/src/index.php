<?php

require_once __DIR__ . '../vendor/autoload.php';

use app\interfaces\ExcelInterface;
use app\interfaces\DataInterface;
use app\data\BeerData;
use app\excel\CreatorExcel;
use app\business\GeneratorExcel;

$now = date('Y-m-d');
$filePath = __DIR__ . 'files/beer-' . $now . '.xslx';

$repository = new BeerData();
$excel = new CreatorExcel();
$generator = new GeneratorExcel($repository, $excel);

$this->generate($filePath);

echo "Se creo excel con exito";