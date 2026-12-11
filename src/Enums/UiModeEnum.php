<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The UI mode of the Session. Defaults to `hosted_page`.
 *
 * Used by:
 * - checkout.session.Ui_mode
 * - V1.Checkout.Sessions.Post.Ui_mode
 */
enum UiModeEnum: string
{
    case Elements = 'elements';
    case EmbeddedPage = 'embedded_page';
    case Form = 'form';
    case HostedPage = 'hosted_page';
}
