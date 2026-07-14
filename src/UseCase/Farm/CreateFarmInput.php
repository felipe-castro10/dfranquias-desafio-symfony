<?php 

namespace App\UseCase\Farm;


class CreateFarmInput{
  public function __construct(
    public readonly string $name,
    public readonly float $size,
    public readonly string $responsible
  ){}
}