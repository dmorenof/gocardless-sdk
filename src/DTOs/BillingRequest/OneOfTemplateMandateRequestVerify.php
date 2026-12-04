<?php

declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequest;

final class OneOfTemplateMandateRequestVerify extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\GoCardlessSDK\Enums\BillingRequest\MandateRequestVerify::class, 'null'];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'enum' => [
                    'always',
                    'minimum',
                    'recommended',
                    'when_available',
                ],
            ],
        ],
        [
            'json' => [
                'null',
            ],
        ],
    ];
}
