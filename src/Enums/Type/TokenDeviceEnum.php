<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of device used for tokenization.
 *
 * Used by:
 * - issuing_network_token_device.Type
 */
enum TokenDeviceEnum: string
{
    case Other = 'other';
    case Phone = 'phone';
    case Watch = 'watch';
}
