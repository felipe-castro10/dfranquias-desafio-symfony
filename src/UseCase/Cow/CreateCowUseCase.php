<?php 


namespace App\UseCase\Cow;

use App\Entity\Cow;
use App\Repository\CowRepository;
use App\Repository\FarmRepository;
use App\UseCase\Cow\CreateCowInput;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use DateTime;


class CreateCowUseCase {
  private EntityManagerInterface $entityManager;
  private CowRepository $cowRepository;

  private FarmRepository $farmRepository;


  public function __construct(EntityManagerInterface $entityManager, CowRepository $cowRepository, FarmRepository $farmRepository){
    $this->entityManager = $entityManager;
    $this->cowRepository = $cowRepository;
    $this->farmRepository = $farmRepository;
  }


  public function execute(CreateCowInput $input ): Cow {


  $cowExists = $this->cowRepository->findOneByCode($input->code);

  if($cowExists) {
    throw new Exception("O código informado já está cadastrado.");
  }



  $farmExists = $this->farmRepository->findOneById($input->farmId);

  if(!$farmExists) {
    throw new Exception("Código fazenda invalido.");
  }

  $sizeFarm = $farmExists->getSize();
  $maximumCapacity = $sizeFarm * 18;
  
  $currentQuantity = $this->cowRepository->countCowsByFarmId($input->farmId);

  if($currentQuantity >= $maximumCapacity){
  throw new Exception("Capacidade máxima da fazenda atinginda. O limite é de {$maximumCapacity} bovinos.");
  } 



  $cow = new Cow();
  $cow->setCode($input->code);
  $cow->setMilk($input->milk);
  $cow->setFood($input->food);
  $cow->setWeight($input->weight);

  $cow->setBirthDate(new DateTime($input->birthDate));
  $cow->setFarm($farmExists);


  $this->entityManager->persist($cow);
  $this->entityManager->flush();


  return $cow;

}

}