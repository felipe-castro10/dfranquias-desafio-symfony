<?php

namespace App\Controller\Api;

use App\UseCase\Farm\CreateFarmInput;
use App\UseCase\Farm\CreateFarmUseCase;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Exception;

#[Route('/api/farms')]


class FarmController extends AbstractController{
    #[Route("", name:"api-farm-create", methods: ["POST"])]

    public function createFarm(Request $request, CreateFarmUseCase $useCase): JsonResponse{
        $data = json_decode($request->getContent(), true);

        if(!isset($data['name']) || !isset($data['size']) || !isset($data['responsible'])){
        return $this->json(['error' => 'Dados incompletos'], Response::HTTP_BAD_REQUEST);
    }  


    $input = new CreateFarmInput(
        $data['name'],
        (float)$data['size'],
        $data['responsible'],
    );
    
    // passando o objeto para o UseCase

    try{
     $farm = $useCase->execute($input);

    return $this->json(['message' => 'Fazenda criada com sucesso!',
    'id' => $farm->getId(),
    'name' => $farm->getName(),], 201);
    }catch(Exception $e){
    return $this->json(['error' => $e->getMessage()],409);
    }

   
}

}   


