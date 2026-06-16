<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

final class HotelController extends AbstractController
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

    #[Route('/hotels', name: 'get_hotels', methods: ['GET'])]
    public function getHotels(): Response
    {
        return new JsonResponse(self::HOTELS, Response::HTTP_OK);
    }

    #[Route('/hotels/{id}', name: 'get_hotel_item', methods: ['GET'])]
    public function getHotelItem(string $id): Response
    {
        foreach (self::HOTELS as $hotel) {
            if ($hotel['id'] === $id) {
                return new JsonResponse($hotel, Response::HTTP_OK);
            }
        }

        return new JsonResponse([], Response::HTTP_OK);
    }

    #[Route('/hotels', name: 'create_hotel', methods: ['POST'])]
    public function createHotel(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);

        $data['id'] = (string) rand(5, 100);

        return new JsonResponse($data, Response::HTTP_CREATED);
    }

    #[Route('/hotels/{id}', name: 'update_hotel', methods: ['PATCH'])]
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

        return new JsonResponse($oldHotel, Response::HTTP_OK);
    }

    #[Route('/hotels/{id}', name: 'delete_hotel', methods: ['DELETE'])]
    public function deleteHotel(string $id): Response
    {
        foreach (self::HOTELS as $hotel) {
            if ($hotel['id'] === $id) {
                return new JsonResponse(null, Response::HTTP_NO_CONTENT);
            }
        }

        throw new NotFoundHttpException();
    }
}
