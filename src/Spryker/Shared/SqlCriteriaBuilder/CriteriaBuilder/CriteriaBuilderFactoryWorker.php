<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Shared\SqlCriteriaBuilder\CriteriaBuilder;

use Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException;

class CriteriaBuilderFactoryWorker implements CriteriaBuilderFactoryWorkerInterface
{
    /**
     * {@inheritDoc}
     */
    public function buildCriteriaBuilder()
    {
        return new CriteriaBuilder();
    }

    /**
     * @deprecated Not supported anymore, throws {@link \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException}.
     *
     * @throws \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException
     *
     * @return never
     */
    public function buildCriteria()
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
    public function buildCriteriaCriterium(mixed $column, mixed $operator, mixed $value)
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
    public function buildCriteriaContainer(mixed $criteria, mixed $glue)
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
    public function buildCriteriaOperator(mixed $className)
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
    public function buildSqlPart(mixed $sql, mixed $parameters)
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
    public function getFactory()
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
    public function setFactory(mixed $factory)
    {
        throw MethodNotSupportedException::forMethod(static::class, __FUNCTION__);
    }
}
