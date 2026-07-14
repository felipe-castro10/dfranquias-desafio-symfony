<?php

namespace App\Controller\Api;
use App\UseCase\Cow\CreateCowUseCase;
use App\UseCase\Cow\CreateCowInput;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;



#[Route('/api/cows')]
final class CowControllerPhpController extends AbstractController
{
    #[Route('', name: 'api-cow-create', methods: ['POST'])]
    public function createCow(Request $request, CreateCowUseCase $useCase): JsonResponse{
        $data = json_decode($request->getContent(), true);


        if(!isset($data['code']) || !isset($data['milk']) || !isset($data['food']) || !isset($data['weight']) || !isset($data['birthDate']) || !isset($data['farmId']))
     {
        return $this->json(['error' => 'Dados incompletos'], Response::HTTP_BAD_REQUEST);
     }


     $input = new CreateCowInput(
        $data['code'],
        (float) $data['milk'],
        (float) $data['food'], 
        (float) $data['weight'],   
        $data['birthDate'],
        (int) $data['farmId'],                                          
     );


     try {
        $cow = $useCase->execute($input);


        return $this->json(['message' => 'Gado cadastrado com sucesso!',
        'id' => $cow->getId(),
        'code' => $cow->getCode()]);
     }catch(\Exception $e){
        return $this->json(['error' => $e->getMessage()], 409);
     }
}
}