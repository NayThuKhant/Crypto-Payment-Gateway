<?php

namespace App\Casts;

use App\Helpers\Money;
use Brick\Math\Exception\MathException;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class MoneyCast implements CastsAttributes
{
    /**
     * @throws MathException
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): ?Money
    {
        return Money::of($value ?? '0');
    }

    /**
     * @throws MathException
     */
    public function set(Model $model, string $key, mixed $value, array $attributes)
    {
        if ($value instanceof Money) {
            return $value;
        }

        return Money::of($value);
    }

    public function serialize(Model $model, string $key, mixed $value, array $attributes)
    {
        return $value->toString();
    }
}
