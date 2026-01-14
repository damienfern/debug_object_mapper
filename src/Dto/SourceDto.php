<?php
namespace App\Dto;

use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\ObjectMapper\Transform\MapCollection;

#[Map(target: TargetDto::class)]
class SourceDto
{
    public string $firstName;
    public string $lastName;
    public int $age;

    /**
     * @var SourceChildDto[]
     */
    #[Map(transform: MapCollection::class)]
//    #[Map(transform: 'object_mapper.transform.map_collection')]
    public array $children = [];
}
