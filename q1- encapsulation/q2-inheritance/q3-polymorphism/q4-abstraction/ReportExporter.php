<?php // Edwin Eyram Kedzi | 22490260 | Q4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string { return "Generated on {$date}"; }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date) {}

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: {$count} | " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $out = [$this->formatHeader(array_keys($rows[0] ?? []))];
        foreach ($rows as $row) {
            $out[] = $this->formatRow($row);
        }
        $out[] = $this->formatFooter(count($rows));

        return implode("\n", $out);
    }
}

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string { return 'csv'; }
    protected function formatHeader(array $columns): string { return implode(',', $columns); }
    protected function formatRow(array $row): string { return implode(',', $row); }
}

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string { return 'md'; }

    protected function formatHeader(array $columns): string
    {
        return "# {$this->title}\n| " . implode(' | ', $columns) . " |\n|" . implode('|', array_fill(0, count($columns), '---')) . '|';
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }
}

