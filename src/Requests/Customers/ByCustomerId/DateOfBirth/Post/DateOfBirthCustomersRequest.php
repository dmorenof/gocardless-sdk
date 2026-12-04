<?php

declare(strict_types=1);

namespace GoCardlessSDK\Requests\Customers\ByCustomerId\DateOfBirth\Post;

final class DateOfBirthCustomersRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'date_of_birth',
    ];

    /**
     * Customer's date of birth, in ISO 8601 format (YYYY-MM-DD).
     * Example: "1985-03-14"
     * Format: date
     */
    public string $date_of_birth;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'date_of_birth' => is_string($value) ? $this->date_of_birth = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
