<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum UiMode: string
{
    case Elements = 'elements';
    case EmbeddedPage = 'embedded_page';
    case Form = 'form';
    case HostedPage = 'hosted_page';
}
