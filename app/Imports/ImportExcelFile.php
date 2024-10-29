<?php

namespace App\Imports;

use App\Models\MaterialAttribute;
use App\Models\MaterialPriceLog;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class ImportExcelFile  implements WithHeadingRow,SkipsEmptyRows
{
    
}
