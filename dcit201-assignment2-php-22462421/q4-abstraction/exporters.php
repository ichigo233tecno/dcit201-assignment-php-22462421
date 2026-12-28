<?php
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date)
    {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count | {$this->stamp($this->date)}";
    }

    final public function export(array $rows): string
    {
        $lines = [$this->formatHeader(array_keys($rows[0] ?? []))];
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        // Quote any value containing a comma, quote or line break.
        $cells = array_map(function ($value): string {
            $value = (string) $value;
            return preg_match('/[",\r\n]/', $value)
                ? '"' . str_replace('"', '""', $value) . '"'
                : $value;
        }, $row);

        return implode(',', $cells);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return "# {$this->title}\n\n"
            . $this->formatRow($columns) . "\n"
            . $this->formatRow(array_fill(0, count($columns), '---'));
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        // Blank line so the footer is not read as part of the table.
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    $path = "$dir/$basename.{$e->getFileExtension()}";
    file_put_contents($path, $e->export($rows));

    return $path;
}
