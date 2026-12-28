<?php

//Kwabena Apea Essah - 22477134
//Q4

declare(strict_types=1);

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter {

    private function csvLine(array $values): string {
        $stream = fopen('php://temp', 'r+');
        if ($stream === false) {
            throw new RuntimeException("Unable to create CSV line.");
        }
        fputcsv($stream, $values, ',', '"', '');
        rewind($stream);
        $line = stream_get_contents($stream);
        fclose($stream);
        return rtrim($line, "\r\n");
    }

    protected function formatTitle(): string {
        return $this->csvLine([$this->title]);
    }

    protected function formatHeader(array $columns): string {
        return $this->csvLine($columns);
    }

    protected function formatRow(array $row): string {
        return $this->csvLine(array_values($row));
    }

    protected function formatFooter(int $count): string {
        return $this->csvLine(["Records", $count, $this->stamp($this->date)]);
    }

    public function getFileExtension(): string {
        return "csv";
    }
}