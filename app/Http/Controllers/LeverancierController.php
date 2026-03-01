<?php

namespace App\Http\Controllers;

use App\Models\LeverancierModel;
use Illuminate\Http\Request;

class LeverancierController extends Controller
{
    private $leverancierModel;

    public function __construct()
    {
        $this->leverancierModel = new LeverancierModel();
    }

    public function index()
    {
        $leveranciers = $this->leverancierModel->sp_GetLeveranciersOverzicht();

        return view('leveranciers.index', [
            'title'        => 'Overzicht Leveranciers',
            'leveranciers' => $leveranciers
        ]);
    }

    public function toonProducten($id)
    {
        $leverancier = $this->leverancierModel->sp_GetLeverancierById($id);
        $producten   = $this->leverancierModel->sp_GetLeverancierProducten($id);

        return view('leveranciers.geleverde-producten', [
            'title'        => 'Geleverde Producten',
            'leverancier'  => $leverancier,
            'producten'    => $producten,
            'geenProducten' => empty($producten)
        ]);
    }

    public function nieuweLevering($leverancierId, $productId)
    {
        $leverancier = $this->leverancierModel->sp_GetLeverancierById($leverancierId);
        $productNaam = $this->leverancierModel->sp_GetProductNaam($productId);

        return view('leveranciers.levering-product', [
            'title'         => 'Levering Product',
            'leverancier'   => $leverancier,
            'productNaam'   => $productNaam,
            'productId'     => $productId,
            'leverancierId' => $leverancierId
        ]);
    }

    public function opslaanLevering(Request $request, $leverancierId, $productId)
    {
        $validated = $request->validate([
            'aantal'                      => 'required|integer|min:1',
            'datum_eerstvolgende_levering' => 'required|date'
        ]);

        $result = $this->leverancierModel->sp_AddProductLevering(
            $leverancierId,
            $productId,
            $validated['aantal'],
            $validated['datum_eerstvolgende_levering']
        );

        if ($result->isActief == 0) {
            $leverancier = $this->leverancierModel->sp_GetLeverancierById($leverancierId);
            $productNaam = $this->leverancierModel->sp_GetProductNaam($productId);

            return view('leveranciers.levering-product', [
                'title'         => 'Levering Product',
                'leverancier'   => $leverancier,
                'productNaam'   => $productNaam,
                'productId'     => $productId,
                'leverancierId' => $leverancierId,
                'error'         => "Het product {$productNaam} van de leverancier {$leverancier->Naam} wordt niet meer geproduceerd."
            ]);
        }

        return redirect()
            ->route('leverancier.toonProducten', $leverancierId)
            ->with('success', 'Levering succesvol toegevoegd.');
    }
}