<?php

namespace App\DTOs;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Arr;

abstract class BaseDTO implements Arrayable
{
    /**
     * Create a new DTO instance from array.
     *
     * @param array $data
     * @return static
     */
    public static function fromArray(array $data): static
    {
        return new static(...$data);
    }

    /**
     * Create a new DTO instance from request.
     *
     * @param \Illuminate\Http\Request $request
     * @return static
     */
    public static function fromRequest($request): static
    {
        return static::fromArray($request->validated());
    }

    /**
     * Convert the DTO to an array.
     *
     * @return array
     */
    public function toArray(): array
    {
        return get_object_vars($this);
    }

    /**
     * Get only the specified keys from the DTO.
     *
     * @param array $keys
     * @return array
     */
    public function only(array $keys): array
    {
        return Arr::only($this->toArray(), $keys);
    }

    /**
     * Get all keys except the specified ones from the DTO.
     *
     * @param array $keys
     * @return array
     */
    public function except(array $keys): array
    {
        return Arr::except($this->toArray(), $keys);
    }
}


