<?php

declare(strict_types=1);

namespace App\Ports;

use Grpc\ProductService\ClientRequest;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TestOkAction extends AbstractController
{
    #[Route('/test', name: self::class, methods: ['GET'])]
    public function __invoke(): Response
    {
        $productClient = new ClientProductServiceClient('service_a:8084', [
            'credentials' => ChannelCredentials::createInsecure(),
        ]);

        $productRequest = (new ClientRequest())->setClientId(5);

        /** @var ProductResponse $response */
        [$response] = $productClient->GetProductsByClient($productRequest)->wait();

        return JsonResponse::fromJsonString('{"key": "value"}')->setSharedMaxAge(300);
    }
}
