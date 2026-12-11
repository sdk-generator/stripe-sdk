<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The button style for the choice. Can be `primary` or `secondary`.
 *
 * Used by:
 * - terminal_reader_reader_resource_choice.Style
 * - V1.Terminal.Readers.ByReader.CollectInputs.Post.InputsItem.Selection.ChoicesItem.Style
 */
enum StyleEnum: string
{
    case Primary = 'primary';
    case Secondary = 'secondary';
}
