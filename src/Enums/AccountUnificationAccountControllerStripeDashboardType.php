<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AccountUnificationAccountControllerStripeDashboardType: string
{
    case Express = 'express';
    case Full = 'full';
    case None = 'none';
}
