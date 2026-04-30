<?php

namespace App\Exceptions;

class NotFoundException extends \RuntimeException
{
    private string $entity;
    private int $id;

    public function __construct(string $entity, int $id, int $code = 0, ?\Throwable $previous = null)
    {
        $this->entity = $entity;
        $this->id = $id;
        $message = "{$entity} с ID {$id} не найден";

        parent::__construct($message, $code, $previous);
    }

    public function getEntity(): string
    {
        return $this->entity;
    }

    public function getId(): int
    {
        return $this->id;
    }
}
