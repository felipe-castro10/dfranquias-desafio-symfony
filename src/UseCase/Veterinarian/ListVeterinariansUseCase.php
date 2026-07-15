<?php 

namespace App\UseCase\Veterinarian;

use App\Entity\Veterinarian;
use App\Repository\VeterinarianRepository;


class ListVeterinariansUseCase {
  private VeterinarianRepository $veterinariRepository;


  public function __construct(VeterinarianRepository $veterinariRepository){
    $this->veterinariRepository = $veterinariRepository;
  }


  public function execute(): array{
    return $this->veterinariRepository->ListVeterinariansOrderByName();
  }
}