<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Country;

class CountryController extends ApiController
{
    public function index()
    {
        $countries = Country::withCount('films')->orderBy('id')->get();

        return response()->json([
            'countries' => $countries->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'filmCount' => $c->films_count,
            ])->values(),
        ]);
    }
}