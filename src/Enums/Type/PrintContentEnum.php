<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of content to print. Currently supports `image`.
 *
 * Used by:
 * - terminal_reader_reader_resource_print_content.Type
 */
enum PrintContentEnum: string
{
    case Image = 'image';
}
