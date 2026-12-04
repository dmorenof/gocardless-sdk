<?php

declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequest;

final class OneOfAppFeeStringable extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = ['string', 'int'];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
                'null',
            ],
        ],
        [
            'json' => [
                'integer',
            ],
        ],
    ];
}
