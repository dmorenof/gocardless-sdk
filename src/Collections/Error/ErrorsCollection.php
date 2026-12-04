<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\Error;

/** @extends \SDKGenerator\Runtime\TypedArray<\GoCardlessSDK\DTOs\Error\ErrorsDTO> */
final class ErrorsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\Error\ErrorsDTO::class;
}
