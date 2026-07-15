<?php

namespace App\Controller\Api;

use App\UseCase\Veterinarian\CreateVeterinarianInput;
use App\UseCase\Veterinarian\CreateVeterinarianUseCase;
use App\UseCase\Veterinarian\ListVeterinariansUseCase;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Exception;


class VeterinarianController extends AbstractController
{
  #[Route('/veterinarian/create', name: 'app_veterinarian_create', methods: ['GET', 'POST'])]
    public function create(Request $request, CreateVeterinarianUseCase $useCase): Response
   {

        $error = null;
        $success = null;
    // Realizando a verificação se o método for POST

    if($request->isMethod('POST')) 
        {
            try{
                //pegando os dados diretamente dos inputs do formulário
                $name = $request->request->get('name');
                $crmv = $request->request->get('crmv');
                // Ultilizando o DTO para receber os valores declarados no formulário
                $input = new CreateVeterinarianInput($name,$crmv);
                $useCase->execute($input);


                $success = 'Veterinário cadastrado com sucesso!';
            }catch(Exception $e){
                $error = $e->getMessage();
            }
        }

        return $this->render('veterinarian/create.html.twig',[
            'error' => $error,
            'success' => $success,
        ]);

   }


   #[Route('/veterinarians', name: 'app_veterinarian_list')]


   public function list(ListVeterinariansUseCase $useCase): Response{
    $veterinarians = $useCase->execute();

    return $this->render('veterinarian/index.html.twig',['veterinarians' => $veterinarians]);
   }
}