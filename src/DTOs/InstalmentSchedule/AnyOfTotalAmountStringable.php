<?php

declare(strict_types=1);

namespace GoCardlessSDK\DTOs\InstalmentSchedule;

final class AnyOfTotalAmountStringable extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', 'int'];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
        ],
        [
            'json' => [
                'integer',
            ],
        ],
    ];
}
