<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Shared\SqlCriteriaBuilder\Exception;

use RuntimeException;

/**
 * Thrown by the methods that were inherited from the abandoned `everon/criteria-builder` and `everon/factory`
 * packages and are no longer implemented.
 */
class MethodNotSupportedException extends RuntimeException
{
    protected const string MESSAGE_TEMPLATE = '%s::%s() is not supported anymore: spryker/sql-criteria-builder no longer depends on the abandoned everon/criteria-builder and everon/factory packages. '
        . 'If your project uses this method, re-implement it at project level, '
        . 'or require spryker/sql-criteria-builder:1.0.4 to keep using the previous everon-based implementation.';

    public static function forMethod(string $className, string $methodName): self
    {
        return new self(sprintf(static::MESSAGE_TEMPLATE, $className, $methodName));
    }
}
