<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CityController extends Controller
{
    // Our "In-Memory" Database
    private static $cities = [
        ['id' => 1, 'name' => 'Addis Ababa', 'country' => 'Ethiopia'],
        ['id' => 2, 'name' => 'Tokyo', 'country' => 'Japan'],
        ['id' => 3, 'name' => 'Paris', 'country' => 'France'],
       
    ];

    public function index()
    {
        return response()->json(self::$cities);
    }

    public function store(Request $request)
    {
        $newCity = [
            'id' => count(self::$cities) + 1,
            'name' => $request->name,
            'country' => $request->country
        ];
        self::$cities[] = $newCity;
        return response()->json($newCity, 201);
    }

    public function show($id)
    {
        $city = collect(self::$cities)->firstWhere('id', $id);
        return $city ? response()->json($city) : response()->json(['message' => 'Not Found'], 404);
    }

    public function update(Request $request, $id)
    {
        foreach (self::$cities as &$city) {
            if ($city['id'] == $id) {
                $city['name'] = $request->name ?? $city['name'];
                $city['country'] = $request->country ?? $city['country'];
                return response()->json($city);
            }
        }
        return response()->json(['message' => 'Not Found'], 404);
    }

    public function destroy($id)
    {
        self::$cities = array_filter(self::$cities, fn($city) => $city['id'] != $id);
        return response()->json(['message' => 'Deleted successfully']);
    }
}