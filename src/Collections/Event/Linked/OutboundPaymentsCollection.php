<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\Event\Linked;

/** @extends \SDKGenerator\Runtime\TypedArray<\GoCardlessSDK\DTOs\OutboundPayment> */
final class OutboundPaymentsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\OutboundPayment::class;
}
