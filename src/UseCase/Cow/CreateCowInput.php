<?php 

namespace App\UseCase\Cow;

class CreateCowInput 
{
    public function __construct(
        public readonly string $code,
        public readonly float $milk,
        public readonly float $food,
        public readonly float $weight,
        public readonly string $birthDate, // Recebemos como string (ex: "Y-m-d")
        public readonly int $farmId        // É comum recebermos o ID da fazenda para buscá-la no banco
    ) {}
}