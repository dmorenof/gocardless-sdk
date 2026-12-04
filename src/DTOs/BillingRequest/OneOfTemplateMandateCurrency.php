<?php

declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequest;

final class OneOfTemplateMandateCurrency extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = ['string', 'null'];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
        ],
        [
            'json' => [
                'null',
            ],
        ],
    ];
}
