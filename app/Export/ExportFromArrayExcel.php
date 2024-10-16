<?php


namespace App\Export;


use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithDefaultStyles;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ExportFromArrayExcel implements WithTitle, FromArray, WithStrictNullComparison, ShouldAutoSize, WithStyles,WithDefaultStyles
{

    private $fileName;
    private $data;
    private $horizontalFreez;
    private $additionalStyle;

    public function __construct($data, $fileName, $horizontalFreez = null, $additionalStyle = null)
    {
        $this->data = $data;
        $this->fileName = $fileName;
        $this->horizontalFreez = $horizontalFreez;
        $this->additionalStyle = $additionalStyle;
    }

    public function title(): string
    {
        return $this->fileName;
    }

    public function array(): array
    {

        return $this->data;
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->freezePane("A2");
        if ($this->horizontalFreez) {
            $sheet->freezePane($this->horizontalFreez);
        }

        $styleToReturn = [
            1 => ['font' => ['bold' => true]]
        ];


//        Check if additional styles given
        if ($this->additionalStyle && count($this->additionalStyle)) {
            if (isset($this->additionalStyle['background'])) {
                $backgrounds = $this->additionalStyle['background'];
                foreach ($backgrounds as $value) {
                    $sheet->getStyle($value['coordinate'])->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()
                        ->setARGB($value['color']);
                }
            }
            if (isset($this->additionalStyle['row'])) {
                foreach ($this->additionalStyle['row'] as $key=>$value){
                    $styleToReturn[$key]=$value;
                }
            }
        }

        return $styleToReturn;
    }

    public function defaultStyles(Style $defaultStyle)
    {
        return [
            'font' => ['size' => 14]
        ];
    }
}
