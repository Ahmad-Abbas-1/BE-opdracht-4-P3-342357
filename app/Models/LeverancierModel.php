<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LeverancierModel extends Model
{
    public function sp_GetLeveranciersOverzicht()
    {
        return DB::select('CALL sp_GetLeveranciersOverzicht()');
    }

    public function sp_GetLeverancierById($leverancierId)
    {
        $result = DB::select(
            'SELECT Id, Naam, Contactpersoon, Leveranciernummer, Mobiel
             FROM Leverancier
             WHERE Id = ?',
            [$leverancierId]
        );
        return !empty($result) ? $result[0] : null;
    }

    public function sp_GetLeverancierProducten($leverancierId)
    {
        return DB::select('CALL sp_GetLeverancierProducten(?)', [$leverancierId]);
    }

    public function sp_AddProductLevering($leverancierId, $productId, $aantal, $datumEerstVolgendeLevering)
    {
        DB::select(
            'CALL sp_AddProductLevering(?, ?, ?, ?, @isActief, @success)',
            [$leverancierId, $productId, $aantal, $datumEerstVolgendeLevering]
        );

        $output = DB::select('SELECT @isActief as isActief, @success as success');
        return $output[0];
    }

    public function sp_GetProductNaam($productId)
    {
        $result = DB::select('SELECT Naam FROM Product WHERE Id = ?', [$productId]);
        return !empty($result) ? $result[0]->Naam : null;
    }
}