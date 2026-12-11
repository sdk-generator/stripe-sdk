<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Channel;

/**
 * The distribution channel associated with the app install.
 *
 * Used by:
 * - apps.install.Channel
 */
enum AppsInstallEnum: string
{
    case PrivateLive = 'private_live';
    case PrivateTest = 'private_test';
    case Public_ = 'public';
    case Review = 'review';
    case Testing = 'testing';
}
