<?php

declare(strict_types=1);

namespace GoCardlessSDK\Enums\Bank;

enum AuthorisationAuthorisationType: string
{
    case Ais = 'ais';
    case Mandate = 'mandate';
    case Payment = 'payment';
}
