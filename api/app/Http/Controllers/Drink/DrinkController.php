<?php

namespace App\Http\Controllers\Drink;

use App\Http\Controllers\Controller;
use App\Http\Requests\Filters\FilterV1Request;
use App\Services\Drinks\DrinksService;
use Illuminate\Http\Request;

class DrinkController extends Controller
{
    public function __construct(
        protected DrinksService $drinksService
    ){}

    /**
     * Display a listing of the resource.
     */
    public function index(FilterV1Request $req)
    {
        return apiSuccess(
            'Todas as bebidas cadastradas',
            [
                'drinks' => $this->drinksService->all($req->validated())
            ]
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
