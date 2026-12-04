<?php

declare(strict_types=1);

namespace GoCardlessSDK\Requests\OutboundPayments\ByOutboundPaymentId\Put;

final class OutboundPaymentsRequest extends \SDKGenerator\Runtime\DTO
{
    public \GoCardlessSDK\DTOs\OutboundPayment\Metadata $metadata;
}
