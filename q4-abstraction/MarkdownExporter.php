<?php

//Kwabena Apea Essah - 22477134
//Q4

declare(strict_types=1);

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter {
    protected function formatTitle(): string {
        return "# " . $this->title;
    }

    protected function formatHeader(array $columns): string {
        $header = "| " . implode(" | ", $columns) . " |";
        $separator = "|";
        foreach ($columns as $column) {
            $separator .= " --- |";
        }
        return $header . PHP_EOL . $separator;
    }

    protected function formatRow(array $row): string {
        return "| " . implode(" | ", array_values($row)) . " |";
    }

    protected function formatFooter(int $count): string {
        return PHP_EOL . "**Total Records:** " . $count
            . PHP_EOL . "**" . $this->stamp($this->date) . "**";
    }
    
    public function getFileExtension(): string {
        return "md";
    }
}