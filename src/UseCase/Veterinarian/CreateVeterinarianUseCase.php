<?php

namespace App\UseCase\Veterinarian;

use App\Entity\Veterinarian;
use App\Repository\VeterinarianRepository;
use Doctrine\ORM\EntityManagerInterface;
use Exception;

class CreateVeterinarianUseCase
{
    private EntityManagerInterface $entityManager;
    private VeterinarianRepository $veterarianRepository;

    public function __construct(EntityManagerInterface $entityManager, VeterinarianRepository $veterarianRepository)
    {
        $this->entityManager = $entityManager;
        $this->veterarianRepository = $veterarianRepository;
    }

    public function execute(CreateVeterinarianInput $input): Veterinarian
    {
    
    $veterinarianExists = $this->veterarianRepository->findByCrmv($input->crmv);

    if ($veterinarianExists) {
        throw new Exception("Veterinário com CRMV já cadastrado");
    }
    
        $veterinarian = new Veterinarian();
        $veterinarian->setName($input->name);
        $veterinarian->setCrmv($input->crmv);

        $this->entityManager->persist($veterinarian);
        $this->entityManager->flush();

        return $veterinarian;
    }
}