<?php

//Kwabean Apea Essah - 22477134
//Q4

declare(strict_types=1);

require_once 'Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string {
    $outputFolder = __DIR__ . '/output';

    if (!is_dir($outputFolder)) {
        mkdir($outputFolder, 0777, true);
    }

    $extension = $e->getFileExtension();
    $filePath = $outputFolder . '/' . $basename . '.' . $extension;

    $content = $e->export($rows);

    if (file_put_contents($filePath, $content) === false) {
        throw new RuntimeException("Unable to save report.");
    }
    return $filePath;
}
