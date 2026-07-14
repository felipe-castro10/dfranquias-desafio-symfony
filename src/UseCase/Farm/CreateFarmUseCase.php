<?php


namespace App\UseCase\Farm;
use App\Entity\Farm;
use App\Repository\FarmRepository;
use Doctrine\ORM\EntityManagerInterface;
use Exception;



class CreateFarmUseCase {
  private EntityManagerInterface $entityManager;
  private FarmRepository $farmRepository;



  public function __construct(EntityManagerInterface $entityManager, FarmRepository $farmRepository) 
  {
    $this->entityManager = $entityManager;
    $this->farmRepository = $farmRepository;
  }


  public function execute(CreateFarmInput $input): Farm{



    $farmExists = $this->farmRepository->findOneByName($input->name);


    if($farmExists) {
      throw new Exception("Este nome já está sendo utilizado.");
    }

    $farm = new Farm();
    $farm->setName($input->name);
    $farm->setSize($input->size);
    $farm->setResponsible($input->responsible);


    $this->entityManager->persist($farm);
    $this->entityManager->flush();

    return $farm;
  }
  
  
}
