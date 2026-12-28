<?php

//Kwabean Apea Essah - 22477134
//Q4

declare(strict_types=1);

require_once 'Exportable.php';
require_once 'Timestampable.php';

abstract class ReportExporter implements Exportable {
    use Timestampable;
    public function __construct(protected string $title, protected string $date) {}

    protected function formatTitle(): string {
        return $this->title;
    }


    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;
    abstract protected function formatFooter(int $count): string;


    final public function export(array $rows): string {
        $output = $this->formatTitle() . PHP_EOL;
 
        $columns = !empty($rows)
            ? array_keys($rows[0])
            : [];

        $output .= $this->formatHeader($columns) . PHP_EOL;

        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . PHP_EOL;
        }

        $output .= $this->formatFooter(count($rows));
        return $output;
    }
}