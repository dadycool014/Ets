<?php

namespace App\Controller;

use App\Document\Session;
use Doctrine\ODM\MongoDB\DocumentManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/sessions')]
class SessionController extends AbstractController
{
    #[Route('', name: 'session_list', methods: ['GET'])]
    public function list(Request $request, DocumentManager $dm): JsonResponse
    {
        $page = $request->query->getInt('page', 1);
        $limit = $request->query->getInt('limit', 10);
        $skip = ($page - 1) * $limit;

        $sessions = $dm->getRepository(Session::class)->findBy([], null, $limit, $skip);
        $total = $dm->getRepository(Session::class)->count([]);

        $data = [];
        foreach ($sessions as $session) {
            $data[] = [
                'id' => $session->getId(),
                'language' => $session->getLanguage(),
                'date' => $session->getDate()->format('Y-m-d'),
                'time' => $session->getTime(),
                'location' => $session->getLocation(),
                'capacity' => $session->getCapacity(),
            ];
        }

        return $this->json([
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
        ]);
    }

    #[Route('', name: 'session_create', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function create(Request $request, DocumentManager $dm, ValidatorInterface $validator): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $session = new Session();
        $session->setLanguage($data['language'] ?? '');
        $session->setDate(new \DateTime($data['date'] ?? 'now'));
        $session->setTime($data['time'] ?? '');
        $session->setLocation($data['location'] ?? '');
        $session->setCapacity($data['capacity'] ?? 0);

        $errors = $validator->validate($session);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[] = $error->getPropertyPath() . ': ' . $error->getMessage();
            }
            return $this->json(['message' => 'Validation failed', 'errors' => $errorMessages], 400);
        }

        $dm->persist($session);
        $dm->flush();

        return $this->json(['id' => $session->getId()], 201);
    }

    #[Route('/{id}', name: 'session_show', methods: ['GET'])]
    public function show(string $id, DocumentManager $dm): JsonResponse
    {
        $session = $dm->getRepository(Session::class)->find($id);

        if (!$session) {
            return $this->json(['message' => 'Session not found'], 404);
        }

        return $this->json([
            'id' => $session->getId(),
            'language' => $session->getLanguage(),
            'date' => $session->getDate()->format('Y-m-d'),
            'time' => $session->getTime(),
            'location' => $session->getLocation(),
            'capacity' => $session->getCapacity(),
        ]);
    }

    #[Route('/{id}', name: 'session_update', methods: ['PUT'])]
    #[IsGranted('ROLE_ADMIN')]
    public function update(string $id, Request $request, DocumentManager $dm, ValidatorInterface $validator): JsonResponse
    {
        $session = $dm->getRepository(Session::class)->find($id);

        if (!$session) {
            return $this->json(['message' => 'Session not found'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['language'])) $session->setLanguage($data['language']);
        if (isset($data['date'])) $session->setDate(new \DateTime($data['date']));
        if (isset($data['time'])) $session->setTime($data['time']);
        if (isset($data['location'])) $session->setLocation($data['location']);
        if (isset($data['capacity'])) $session->setCapacity($data['capacity']);

        $errors = $validator->validate($session);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[] = $error->getPropertyPath() . ': ' . $error->getMessage();
            }
            return $this->json(['message' => 'Validation failed', 'errors' => $errorMessages], 400);
        }

        $dm->flush();

        return $this->json(['message' => 'Session updated']);
    }

    #[Route('/{id}', name: 'session_delete', methods: ['DELETE'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(string $id, DocumentManager $dm): JsonResponse
    {
        $session = $dm->getRepository(Session::class)->find($id);

        if (!$session) {
            return $this->json(['message' => 'Session not found'], 404);
        }

        $dm->remove($session);
        $dm->flush();

        return $this->json(['message' => 'Session deleted']);
    }
}
