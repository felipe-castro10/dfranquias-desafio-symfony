<?php 

namespace App\UseCase\Veterinarian;


class CreateVeterinarianInput{
  public function __construct(
    public readonly string $name,
    public readonly string $crmv,
  ){}
}