<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - deleted_terminal.configuration.Object
 * - terminal.configuration.Object
 */
enum TerminalConfigurationEnum: string
{
    case Terminalconfiguration = 'terminal.configuration';
}
