<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Type60: string
{
    case HostedConfirmation = 'hosted_confirmation';
    case PortalHomepage = 'portal_homepage';
    case Redirect = 'redirect';
}
