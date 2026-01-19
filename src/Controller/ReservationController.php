<?php

namespace App\Controller;

use App\Document\Reservation;
use App\Document\Session;
use App\Document\User;
use Doctrine\ODM\MongoDB\DocumentManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/reservations')]
class ReservationController extends AbstractController
{
    #[Route('', name: 'reservation_list', methods: ['GET'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function list(DocumentManager $dm): JsonResponse
    {
        /** @var User $user */
        $user = $this->getUser();
        $reservations = $dm->getRepository(Reservation::class)->findBy(['user' => $user]);

        $data = [];
        foreach ($reservations as $reservation) {
            $data[] = [
                'id' => $reservation->getId(),
                'session' => [
                    'id' => $reservation->getSession()->getId(),
                    'language' => $reservation->getSession()->getLanguage(),
                    'date' => $reservation->getSession()->getDate()->format('Y-m-d'),
                    'time' => $reservation->getSession()->getTime(),
                    'location' => $reservation->getSession()->getLocation(),
                ],
                'reservationDate' => $reservation->getReservationDate()->format('Y-m-d H:i:s'),
            ];
        }

        return $this->json($data);
    }

    #[Route('', name: 'reservation_create', methods: ['POST'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function create(Request $request, DocumentManager $dm): JsonResponse
    {
        /** @var User $user */
        $user = $this->getUser();
        $data = json_decode($request->getContent(), true);

        if (!isset($data['sessionId'])) {
            return $this->json(['message' => 'Session ID is required'], 400);
        }

        $session = $dm->getRepository(Session::class)->find($data['sessionId']);
        if (!$session) {
            return $this->json(['message' => 'Session not found'], 404);
        }

        // Check if user already reserved this session
        $existingReservation = $dm->getRepository(Reservation::class)->findOneBy([
            'user' => $user,
            'session' => $session
        ]);

        if ($existingReservation) {
            return $this->json(['message' => 'You have already reserved this session'], 400);
        }

        // Check capacity
        $currentReservationsCount = $dm->getRepository(Reservation::class)->count(['session' => $session]);
        if ($currentReservationsCount >= $session->getCapacity()) {
            return $this->json(['message' => 'Session is full'], 400);
        }

        $reservation = new Reservation();
        $reservation->setUser($user);
        $reservation->setSession($session);
        $reservation->setReservationDate(new \DateTime());

        $dm->persist($reservation);
        $dm->flush();

        return $this->json(['id' => $reservation->getId()], 201);
    }

    #[Route('/{id}', name: 'reservation_cancel', methods: ['DELETE'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function cancel(string $id, DocumentManager $dm): JsonResponse
    {
        /** @var User $user */
        $user = $this->getUser();
        $reservation = $dm->getRepository(Reservation::class)->find($id);

        if (!$reservation) {
            return $this->json(['message' => 'Reservation not found'], 404);
        }

        if ($reservation->getUser()->getId() !== $user->getId()) {
            return $this->json(['message' => 'Unauthorized'], 403);
        }

        $dm->remove($reservation);
        $dm->flush();

        return $this->json(['message' => 'Reservation cancelled']);
    }
}
