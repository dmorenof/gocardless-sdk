<?php

declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequest;

final class OneOfTemplateMandateCurrency extends \Dmorenof\SdkRuntime\OneOf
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
