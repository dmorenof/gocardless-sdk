<?php

declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequest;

final class OneOfWithActionNullableBankAuthorisation extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\GoCardlessSDK\DTOs\Bank\Authorisation::class, 'null'];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'id',
            ],
            'enum' => [
                'authorisation_type' => [
                    'ais',
                    'mandate',
                    'payment',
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
