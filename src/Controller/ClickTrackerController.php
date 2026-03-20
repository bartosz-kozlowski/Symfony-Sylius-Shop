<?php
declare(strict_types=1);

namespace App\Controller;

use App\Entity\Tracking\Click;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class ClickTrackerController
{
    #[Route('/click-tracker', name: 'click_tracker', methods: ['POST'])]
    public function track(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        // walidacja
        if (empty($data['path']) || empty($data['element'])) {
            return new JsonResponse(['status' => 'error'], 400);
        }

        // tylko strony produktów
        if (!str_contains($data['path'], '/products/')) {
            return new JsonResponse(['status' => 'ignored']);
        }

        $click = new Click();
        $click->setPath($data['path']);
        $click->setElement($data['element']);
        $click->setTimestamp(new \DateTime());
        
        $em->persist($click);
        $em->flush();

        return new JsonResponse(['status' => 'ok']);
    }
}
