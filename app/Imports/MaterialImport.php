<?php

namespace App\Imports;

use App\Models\MaterialAttribute;
use App\Models\MaterialPriceLog;
use Maatwebsite\Excel\Concerns\ToModel;

class MaterialImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $materialAttribute = MaterialAttribute::where('material_id', $row[0])->first();

        if ($materialAttribute) {
            $materialAttribute->update([
                'price' => $row[3],
            ]);

            $this->logPrice($materialAttribute->material_id, $materialAttribute->id, $row[3], 'bulk_upload');
        }

        return $materialAttribute;
    }
    private function logPrice($materialId, $attributeId, $price, $source)
    {
        MaterialPriceLog::create([
            'material_id' => $materialId,
            'attribute_id' => $attributeId,
            'price' => $price,
            'source' => $source,
        ]);
    }
}
