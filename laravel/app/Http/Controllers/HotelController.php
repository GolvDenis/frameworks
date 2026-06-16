<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use function response;

class HotelController extends Controller
{
    public const HOTELS = [
        [
            'id'          => '1',
            'name'        => 'Grand Hotel',
            'address'     => 'Kyiv, Main Street 1',
            'stars'       => 5,
            'description' => 'Luxury hotel in the city center',
        ],
        [
            'id'          => '2',
            'name'        => 'Sea View Resort',
            'address'     => 'Odesa, Beach Avenue 15',
            'stars'       => 4,
            'description' => 'Beautiful resort with a panoramic sea view',
        ],
        [
            'id'          => '3',
            'name'        => 'Mountain Lodge',
            'address'     => 'Lviv, Carpathian Street 7',
            'stars'       => 3,
            'description' => 'Cozy lodge surrounded by mountains',
        ],
    ];

    public function getHotels(): Response
    {
        return response()->json(self::HOTELS, Response::HTTP_OK);
    }

    public function getHotelItem(string $id): Response
    {
        foreach (self::HOTELS as $hotel) {
            if ($hotel['id'] === $id) {
                return response()->json($hotel, Response::HTTP_OK);
            }
        }

        return response()->json([], Response::HTTP_OK);
    }

    public function createHotel(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);

        $data['id'] = (string) rand(5, 100);

        return response()->json($data, Response::HTTP_CREATED);
    }

    public function updateHotel(string $id, Request $request): Response
    {
        $data = json_decode($request->getContent(), true);

        $oldHotel = null;

        foreach (self::HOTELS as $hotel) {
            if ($hotel['id'] === $id) {
                $oldHotel = $hotel;
            }
        }

        if (!$oldHotel) {
            throw new NotFoundHttpException();
        }

        if (isset($data['name'])) {
            $oldHotel['name'] = $data['name'];
        }

        if (isset($data['address'])) {
            $oldHotel['address'] = $data['address'];
        }

        if (isset($data['stars'])) {
            $oldHotel['stars'] = $data['stars'];
        }

        if (isset($data['description'])) {
            $oldHotel['description'] = $data['description'];
        }

        return response()->json($oldHotel, Response::HTTP_OK);
    }

    public function deleteHotel(string $id): Response
    {
        foreach (self::HOTELS as $hotel) {
            if ($hotel['id'] === $id) {
                return response()->json(null, Response::HTTP_NO_CONTENT);
            }
        }

        throw new NotFoundHttpException();
    }
}
