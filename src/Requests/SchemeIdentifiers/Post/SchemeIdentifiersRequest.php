<?php

declare(strict_types=1);

namespace GoCardlessSDK\Requests\SchemeIdentifiers\Post;

final class SchemeIdentifiersRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
        'scheme',
    ];

    public \GoCardlessSDK\Requests\SchemeIdentifiers\Post\SchemeIdentifiers\IdentifiersLinksRequest $links;
    /**
     * The name which appears on customers' bank statements. This should usually be the merchant's trading name.
     */
    public string $name;
    public \GoCardlessSDK\Enums\SchemeIdentifier\Scheme $scheme;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'scheme' => is_string($value) ? $this->scheme = \GoCardlessSDK\Enums\SchemeIdentifier\Scheme::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
