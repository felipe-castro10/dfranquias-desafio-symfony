<?php

namespace App\Controller\Api;

use App\UseCase\Veterinarian\CreateVeterinarianInput;
use App\UseCase\Veterinarian\CreateVeterinarianUseCase;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Exception;

#[Route('/api/veterinarians')]
class VeterinarianController extends AbstractController
{
    #[Route('', name: 'api_veterinarian_create', methods: ['POST'])]
    public function create(Request $request, CreateVeterinarianUseCase $useCase): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['name']) || !isset($data['crmv'])) {
            return $this->json(['error' => 'Dados incompletos'], 400);
        }


        $input = new CreateVeterinarianInput(
            $data['name'],
            $data['crmv'],
        );


        try {
      $veterinarian = $useCase->execute($input);

        return $this->json([
            'message' => 'Veterinário criado com sucesso!',
            'id' => $veterinarian->getId(),
            'name' => $veterinarian->getName(),
            'crmv' => $veterinarian->getCrmv()
        ], 201);
        }catch (Exception $e){
            return $this->json(['error' => $e->getMessage()],409);
        }
      
    }
}