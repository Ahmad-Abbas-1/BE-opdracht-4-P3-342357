<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AllergeenModel extends Model
{
    public function sp_GetAllergenen()
    {
        return DB::select('CALL SP_GetAllergenen()');
    }

    public function sp_GetAllergeenById($id)
    {
        return DB::selectOne('CALL SP_GetAllergeenById(:id)', [
            'id' => $id
        ]);
    }

    public function sp_CreateAllergeen($naam, $omschrijving)
    {
        $row = DB::selectOne(
            'CALL SP_CreateAllergeen(:naam, :omschrijving)',
            [
                'naam'        => $naam,
                'omschrijving' => $omschrijving
            ]
        );
        return $row->new_id;
    }

    public function sp_UpdateAllergeen($id, $naam, $omschrijving)
    {
        $row = DB::selectOne(
            'CALL SP_UpdateAllergeen(:id, :naam, :omschrijving)',
            [
                'id'          => $id,
                'naam'        => $naam,
                'omschrijving' => $omschrijving
            ]
        );
        return $row->affected ?? 0;
    }

    public function sp_DeleteAllergeen($id)
    {
        $result = DB::selectOne(
            'CALL SP_DeleteAllergeen(:id)',
            ['id' => $id]
        );
        return $result->affected ?? 0;
    }

    public function sp_GetProductenMetAllergeen($allergeenId = null)
    {
        return DB::select(
            'CALL SP_GetProductenMetAllergeen(:allergeenId)',
            ['allergeenId' => $allergeenId]
        );
    }

    public function sp_GetLeverancierVanProduct($productId)
    {
        return DB::selectOne(
            'CALL SP_GetLeverancierVanProduct(:productId)',
            ['productId' => $productId]
        );
    }
}