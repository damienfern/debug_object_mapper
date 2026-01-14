<?php
namespace App\Dto;

use Symfony\Component\ObjectMapper\Attribute\Map;

#[Map(target: TargetChildDto::class)]
class SourceChildDto
{
    public string $name;
    public int $age;
}

