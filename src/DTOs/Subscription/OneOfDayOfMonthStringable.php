<?php

declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Subscription;

final class OneOfDayOfMonthStringable extends \Dmorenof\SdkRuntime\OneOf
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
