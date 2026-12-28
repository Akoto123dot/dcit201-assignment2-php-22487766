<?php
declare(strict_types=1);

/*
 * Name: DORIS AGYEI
 * Student ID: 22487766
 * Question: 4 - Abstraction
 */

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", $row);
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}