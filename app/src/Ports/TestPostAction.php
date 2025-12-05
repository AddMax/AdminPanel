<?php

declare(strict_types=1);

namespace App\Ports;

use App\Application\Dto\Comment;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Serializer\SerializerInterface;

class TestPostAction extends AbstractController
{
    #[Route(
        path: '/test/{testId}',
        name: self::class,
        requirements: ['testId' => Requirement::POSITIVE_INT],
        methods: ['POST'],
    )]
    public function __invoke(
        int $testId,
        SerializerInterface $serializer,
    ): Response {
        $commentDto = new Comment($testId);

        return new JsonResponse(
            $serializer->serialize(
                $commentDto,
                'json',
                ['groups' => 'comment:item'],
            ),
            Response::HTTP_OK,
            [],
            true
        );
    }
}
