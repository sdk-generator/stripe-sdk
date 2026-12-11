<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of information to be displayed by the reader. Only `cart` is currently supported.
 *
 * Used by:
 * - terminal_reader_reader_resource_set_reader_display_action.Type
 * - V1.Terminal.Readers.ByReader.SetReaderDisplay.Post.Type
 */
enum DisplayActionEnum: string
{
    case Cart = 'cart';
}
