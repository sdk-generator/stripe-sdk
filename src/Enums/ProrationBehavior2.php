<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ProrationBehavior2: string
{
    case CreateProrations = 'create_prorations';
    case None = 'none';
}
