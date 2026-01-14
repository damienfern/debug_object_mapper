<?php

namespace App\Dto;

class TargetDto
{
    public string $firstName;
    public string $lastName;
    public int $age;

    /**
     * @var TargetChildDto[]
     */
    public array $children = [];
}
