<?php

namespace App\Helpers;

use Brick\Math\BigDecimal;
use Brick\Math\BigInteger;
use Brick\Math\Exception\MathException;
use Brick\Math\RoundingMode;
use Illuminate\Support\Str;

readonly class Money implements \JsonSerializable
{
    const int SCALE = 20;

    const RoundingMode ROUNDING_MODE = RoundingMode::HALF_DOWN;

    private function __construct(
        private BigDecimal $amount,
        private int $scale,
    ) {}

    /**
     * Creates a Money instance from a string value.
     * Sets the scale and rounding mode for the BigDecimal amount.
     *
     * @param  string  $value  The monetary value.
     * @param  int  $scale  Optional scale for the amount. Defaults to SCALE constant.
     * @return self A new Money instance.
     *
     * @throws MathException if the provided value is invalid for BigDecimal.
     */
    public static function of(string $value, int $scale = self::SCALE): self
    {
        return new self(BigDecimal::of($value)->toScale($scale, self::ROUNDING_MODE), $scale);
    }

    /**
     * Decimal Convertor.
     *
     * @param  string  $value  The token value in string format.
     * @param  int  $decimals  The number of token decimals
     * @return self Value after conversion.
     *
     * @throws MathException if the conversion fails.
     */
    public static function ofDecimal(string $value, int $decimals = 0): self
    {
        $divisor = BigDecimal::of('1'.str_repeat('0', $decimals));
        $value = BigDecimal::of($value)->dividedBy($divisor, self::SCALE, self::ROUNDING_MODE);

        return new self($value, self::SCALE);
    }

    /**
     * Creates a Money instance from hex value to decimals.
     *
     * @param  string  $hex  Value returns from the EVM chain.
     * @param  int  $decimals  The number of token decimals, 0 means tokens has no decimals.
     * @return self A new Money instance.
     *
     * @throws MathException if the conversion fails.
     */
    public static function ofEVM(string $hex, int $decimals = 0): self
    {
        if (Str::startsWith($hex, '0x')) {
            $hex = Str::substr($hex, 2);
        }
        $wei = BigInteger::fromBase($hex, 16)->toBase(10);

        return self::ofDecimal($wei, $decimals);
    }

    /**
     * Performs an arithmetic operation (addition, subtraction, multiplication, or division) on the current Money instance.
     *
     * @param  string  $operation  The operation type: 'plus', 'minus', 'multipliedBy', 'dividedBy'.
     * @param  Money|string  $amount  The amount to operate with, either as a Money instance or a string.
     * @return self A new Money instance.
     *
     * @throws MathException if an invalid value is provided or an error occurs in BigDecimal operations.
     */
    private function operate(string $operation, Money|string $amount): self
    {
        $value = $amount instanceof self ? $amount->amount : BigDecimal::of($amount);
        $result = match ($operation) {
            'plus' => $this->amount->plus($value),
            'minus' => $this->amount->minus($value),
            'multipliedBy' => $this->amount->multipliedBy($value),
            'dividedBy' => $this->amount->dividedBy($value, $this->scale, self::ROUNDING_MODE),
            default => throw new MathException('Invalid operation: '.$operation),
        };

        return new self($result->toScale($this->scale, self::ROUNDING_MODE), $this->scale);
    }

    /**
     * Adds a specified amount to the current Money instance.
     *
     * @param  Money|string  $amount  The amount to add, either as a Money instance or a string.
     * @return self A new Money instance with the sum.
     *
     * @throws MathException if an invalid value is provided.
     */
    public function add(Money|string $amount): self
    {
        return $this->operate('plus', $amount);
    }

    /**
     * Subtracts a specified amount from the current Money instance.
     *
     * @param  Money|string  $amount  The amount to subtract, either as a Money instance or a string.
     * @return self A new Money instance with the difference.
     *
     * @throws MathException if an invalid value is provided.
     */
    public function subtract(Money|string $amount): self
    {
        return $this->operate('minus', $amount);
    }

    /**
     * Multiplies the current Money instance by a specified amount.
     *
     * @param  Money|string  $amount  The amount to multiply by, either as a Money instance or a string.
     * @return self A new Money instance.
     *
     * @throws MathException if an invalid value is provided.
     */
    public function multiply(Money|string $amount): self
    {
        return $this->operate('multipliedBy', $amount);
    }

    /**
     * Divides the current Money instance by a specified amount.
     *
     * @param  Money|string  $amount  The amount to divide by, either as a Money instance or a string.
     * @return self A new Money instance.
     *
     * @throws MathException if an invalid value is provided.
     */
    public function divide(Money|string $amount): self
    {
        return $this->operate('dividedBy', $amount);
    }

    /**
     * Compares the current Money instance to another amount using the specified comparison method.
     *
     * @param  string  $method  The comparison type: 'isGreaterThan', 'isLessThan', 'isEqualTo', 'isGreaterThanOrEqualTo', 'isLessThanOrEqualTo'.
     * @param  Money|string  $amount  The amount to compare, either as a Money instance or a string.
     * @return bool True if the comparison condition is met, false otherwise.
     */
    private function compare(string $method, Money|string $amount): bool
    {
        $value = $amount instanceof self ? $amount->amount : BigDecimal::of($amount);

        return match ($method) {
            'isGreaterThan' => $this->amount->isGreaterThan($value),
            'isLessThan' => $this->amount->isLessThan($value),
            'isEqualTo' => $this->amount->isEqualTo($value),
            'isGreaterThanOrEqualTo' => $this->amount->isGreaterThanOrEqualTo($value),
            'isLessThanOrEqualTo' => $this->amount->isLessThanOrEqualTo($value),
        };
    }

    /**
     * Checks if the current Money instance is greater than a specified amount.
     *
     * @param  Money|string  $amount  The amount to compare with.
     * @return bool True if greater, false otherwise.
     */
    public function greaterThan(Money|string $amount): bool
    {
        return $this->compare('isGreaterThan', $amount);
    }

    /**
     * Checks if the current Money instance is less than a specified amount.
     *
     * @param  Money|string  $amount  The amount to compare with.
     * @return bool True if less, false otherwise.
     */
    public function lessThan(Money|string $amount): bool
    {
        return $this->compare('isLessThan', $amount);
    }

    /**
     * Checks if the current Money instance is equal to a specified amount.
     *
     * @param  Money|string  $amount  The amount to compare with.
     * @return bool True if equal, false otherwise.
     */
    public function equals(Money|string $amount): bool
    {
        return $this->compare('isEqualTo', $amount);
    }

    /**
     * Checks if the current Money instance is greater than or equal to a specified amount.
     *
     * @param  Money|string  $amount  The amount to compare with.
     * @return bool True if greater or equal, false otherwise.
     */
    public function greaterThanOrEqual(Money|string $amount): bool
    {
        return $this->compare('isGreaterThanOrEqualTo', $amount);
    }

    /**
     * Checks if the current Money instance is less than or equal to a specified amount.
     *
     * @param  Money|string  $amount  The amount to compare with.
     * @return bool True if less or equal, false otherwise.
     */
    public function lessThanOrEqual(Money|string $amount): bool
    {
        return $this->compare('isLessThanOrEqualTo', $amount);
    }

    /**
     * Converts the amount to a string and removes unnecessary trailing zeros.
     *
     * @return string The formatted amount as a string.
     */
    public function toString(): string
    {
        return rtrim(rtrim((string) $this->amount, '0'), '.');
    }

    /**
     * Converts the Money instance to a string.
     *
     * @return string The formatted amount as a string.
     */
    public function __toString(): string
    {
        return $this->toString();
    }

    /**
     * Serializes the Money instance to JSON format.
     *
     * @return string The formatted amount as a JSON-encoded string.
     */
    public function jsonSerialize(): string
    {
        return $this->toString();
    }

    /**
     * Converts the Money instance to Hex that evm can accept.
     *
     * @return string The formatted amount as a string.
     *
     * @throws MathException
     */
    public function toEVM(int $decimals = 0): string
    {
        $multiplier = BigDecimal::of('1'.str_repeat('0', $decimals));
        $raw = $this->amount->multipliedBy($multiplier)->toScale(0, self::ROUNDING_MODE)->toBigInteger();
        $hex = $raw->toBase(16);

        return '0x'.ltrim($hex, '0') ?: '0';
    }

    /**
     * Converts the Money instance the smallest unit with decimals to work with crypto chains
     *
     * @return string The formatted amount as a string.
     *
     * @throws MathException
     */
    public function toSmallestUnit(int $decimals = 0): string
    {
        $multiplier = BigDecimal::of('1'.str_repeat('0', $decimals));
        $raw = $this->amount->multipliedBy($multiplier)->toScale(0, self::ROUNDING_MODE)->toBigInteger();

        return (string) $raw;
    }

    /**
     * Get the underlying driver instance.
     *
     * @return BigDecimal Return the underlying driver instance.
     */
    public function instance(): BigDecimal
    {
        return $this->amount;
    }

    /**
     * Returns a new Money instance with the percentage of the current amount.
     *
     * @param  string  $percent  The percentage to calculate.
     * @return self A new Money instance with the calculated percentage.
     *
     * @throws MathException
     */
    public function percentageOf(string $percent): self
    {
        return $this->multiply($percent)->divide('100');
    }

    /**
     * Calculates the maximum amount that can be withdrawn such that
     * after applying the percentage fee, the total equals the current amount.
     *
     * @param  string|float  $percentage  The fee percentage (e.g., 0.5 for 0.5%).
     * @return self The maximum withdrawable amount before fee.
     *
     * @throws MathException
     */
    public function maxAmountBeforePercentage(string|float $percentage): self
    {
        $percentageDecimal = BigDecimal::of((string) $percentage)->dividedBy('100', $this->scale, self::ROUNDING_MODE);
        $divisor = BigDecimal::of('1')->plus($percentageDecimal);

        $maxAmount = $this->amount->dividedBy($divisor, $this->scale, self::ROUNDING_MODE);

        return new self($maxAmount, $this->scale);
    }
}
