<?php

namespace App\Support;

use DateTimeInterface;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Border;
use OpenSpout\Common\Entity\Style\BorderPart;
use OpenSpout\Common\Entity\Style\CellAlignment;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportSpreadsheet
{
    private const BRAND_COLOR = 'D97D54';
    private const MONEY_FORMAT = '"Rp" #,##0';

    public function __construct(
        private string $title,
        private string $periodLabel,
        private DateTimeInterface $printedAt,
        private array $summary,
        private array $headers,
        private array $columnWidths,
        private array $rows,
        private array $moneyColumns = [],
        private ?array $totalRow = null,
        private ?string $note = null,
    ) {}

    public function download(string $filename): BinaryFileResponse
    {
        $path = tempnam(sys_get_temp_dir(), 'laporan_');
        $this->writeTo($path);

        return response()->download($path, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend();
    }

    private function writeTo(string $path): void
    {
        $columnCount = count($this->headers);
        $lastColumn = $columnCount - 1;

        $options = new Options();
        foreach ($this->columnWidths as $index => $width) {
            $options->setColumnWidth($width, $index + 1);
        }

        foreach ([1, 2, 3, 4] as $row) {
            $options->mergeCells(0, $row, $lastColumn, $row);
        }

        $writer = new Writer($options);
        $writer->openToFile($path);
        $writer->getCurrentSheet()->setName('Laporan');

        $writer->addRow(Row::fromValues(['POJOK CAFE'], (new Style())->setFontBold()->setFontSize(16)->setFontColor(self::BRAND_COLOR)));
        $writer->addRow(Row::fromValues([$this->title], (new Style())->setFontBold()->setFontSize(13)));
        $writer->addRow(Row::fromValues(['Periode: ' . $this->periodLabel]));
        $writer->addRow(Row::fromValues(['Dicetak: ' . $this->printedAt->format('d M Y, H:i') . ' WIB'], (new Style())->setFontColor('6B7280')));
        $writer->addRow(Row::fromValues([]));

        $writer->addRow(Row::fromValues(['RINGKASAN'], (new Style())->setFontBold()->setFontColor(self::BRAND_COLOR)));
        foreach ($this->summary as [$label, $value, $isMoney]) {
            $valueStyle = (new Style())->setFontBold()->setCellAlignment(CellAlignment::LEFT);
            if ($isMoney) {
                $valueStyle->setFormat(self::MONEY_FORMAT);
            }
            $writer->addRow(new Row([
                Cell::fromValue($label),
                Cell::fromValue(''),
                Cell::fromValue($value, $valueStyle),
            ]));
        }
        $writer->addRow(Row::fromValues([]));

        $border = new Border(
            new BorderPart(Border::TOP, 'BFBFBF', Border::WIDTH_THIN),
            new BorderPart(Border::BOTTOM, 'BFBFBF', Border::WIDTH_THIN),
            new BorderPart(Border::LEFT, 'BFBFBF', Border::WIDTH_THIN),
            new BorderPart(Border::RIGHT, 'BFBFBF', Border::WIDTH_THIN),
        );

        $headerStyle = (new Style())
            ->setFontBold()
            ->setFontColor(Color::WHITE)
            ->setBackgroundColor(self::BRAND_COLOR)
            ->setCellAlignment(CellAlignment::CENTER)
            ->setShouldWrapText()
            ->setBorder($border);
        $writer->addRow(Row::fromValues($this->headers, $headerStyle));

        if ($this->rows === []) {
            $writer->addRow(Row::fromValues(['Tidak ada data pada periode ini.'], (new Style())->setFontColor('6B7280')));
        }

        foreach ($this->rows as $index => $values) {
            $fill = $index % 2 === 1 ? 'FBF1EC' : null;

            $cells = [];
            foreach ($values as $column => $value) {
                $style = (new Style())->setBorder($border)->setShouldWrapText();
                if ($fill) {
                    $style->setBackgroundColor($fill);
                }
                if (in_array($column, $this->moneyColumns, true)) {
                    $style->setFormat(self::MONEY_FORMAT);
                }
                if ($column === 0) {
                    $style->setCellAlignment(CellAlignment::CENTER);
                }
                $cells[] = Cell::fromValue($value, $style);
            }
            $writer->addRow(new Row($cells));
        }

        if ($this->totalRow && $this->rows !== []) {
            [$label, $value] = $this->totalRow;
            $totalStyle = (new Style())->setFontBold()->setBorder($border)->setBackgroundColor('F3E1D8');

            $cells = array_fill(0, $columnCount, null);
            $cells[0] = $label;
            $cells[end($this->moneyColumns)] = $value;

            $writer->addRow(new Row(array_map(
                fn ($cellValue, $column) => Cell::fromValue(
                    $cellValue ?? '',
                    in_array($column, $this->moneyColumns, true)
                        ? (clone $totalStyle)->setFormat(self::MONEY_FORMAT)
                        : $totalStyle
                ),
                $cells,
                array_keys($cells)
            )));
        }

        if ($this->note) {
            $writer->addRow(Row::fromValues([]));
            $writer->addRow(Row::fromValues(['Catatan: ' . $this->note], (new Style())->setFontColor('6B7280')));
        }

        $writer->close();
    }
}
