<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Shared\SqlCriteriaBuilder\CriteriaBuilder;

use Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException;

class SqlPart implements SqlPartInterface
{
    /**
     * @param string $sql
     * @param array<string, mixed> $parameters
     */
    public function __construct(protected string $sql, protected array $parameters)
    {
    }

    /**
     * {@inheritDoc}
     */
    public function getSql()
    {
        return $this->sql;
    }

    /**
     * {@inheritDoc}
     */
    public function getParameters()
    {
        return $this->parameters;
    }

    /**
     * @deprecated Not supported anymore, throws {@link \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException}.
     *
     * @throws \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException
     *
     * @return never
     */
    public function setSql(mixed $sql)
    {
        throw MethodNotSupportedException::forMethod(static::class, __FUNCTION__);
    }

    /**
     * @deprecated Not supported anymore, throws {@link \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException}.
     *
     * @throws \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException
     *
     * @return never
     */
    public function setParameters(mixed $parameters)
    {
        throw MethodNotSupportedException::forMethod(static::class, __FUNCTION__);
    }

    /**
     * @deprecated Not supported anymore, throws {@link \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException}.
     *
     * @throws \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException
     *
     * @return never
     */
    public function getParameterValue(mixed $name)
    {
        throw MethodNotSupportedException::forMethod(static::class, __FUNCTION__);
    }

    /**
     * @deprecated Not supported anymore, throws {@link \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException}.
     *
     * @throws \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException
     *
     * @return never
     */
    public function setParameterValue(mixed $name, mixed $value)
    {
        throw MethodNotSupportedException::forMethod(static::class, __FUNCTION__);
    }

    /**
     * @deprecated Not supported anymore, throws {@link \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException}.
     *
     * @throws \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException
     *
     * @return never
     */
    public function toArray(mixed $deep = false)
    {
        throw MethodNotSupportedException::forMethod(static::class, __FUNCTION__);
    }
}
