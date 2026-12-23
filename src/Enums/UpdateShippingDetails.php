<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum UpdateShippingDetails: string
{
    case ClientOnly = 'client_only';
    case ServerOnly = 'server_only';
}
