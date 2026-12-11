<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Channel;

/**
 * Used by:
 * - V1.Apps.Installs.Get.Query.Channel
 * - V1.Apps.Installs.Post.Channel
 */
enum AppsInstallsEnum: string
{
    case PrivateLive = 'private_live';
    case PrivateTest = 'private_test';
    case Public_ = 'public';
    case Testing = 'testing';
}
