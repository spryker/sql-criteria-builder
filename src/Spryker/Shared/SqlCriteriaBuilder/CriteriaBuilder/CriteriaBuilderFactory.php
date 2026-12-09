<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Shared\SqlCriteriaBuilder\CriteriaBuilder;

use Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException;

/**
 * @deprecated The criteria builder needs no dependency injection anymore. Use {@link \Spryker\Shared\SqlCriteriaBuilder\CriteriaBuilder\CriteriaBuilderFactoryWorker::buildCriteriaBuilder()} or instantiate {@link \Spryker\Shared\SqlCriteriaBuilder\CriteriaBuilder\CriteriaBuilder} directly.
 */
class CriteriaBuilderFactory
{
    /**
     * @deprecated Not supported anymore, throws {@link \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException}.
     *
     * @throws \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException
     *
     * @return never
     */
    public function injectDependencies(mixed $className, mixed $instance)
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
    public function injectDependenciesOnce(mixed $className, mixed $instance)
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
    public function getDependencyContainer()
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
    public function getFullClassName(mixed $namespace, mixed $className)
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
    public function classExists(mixed $class)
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
    public function buildWorker(mixed $className)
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
    public function registerWorkerCallback(mixed $name, mixed $worker)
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
    public function getWorkerByName(mixed $name)
    {
        throw MethodNotSupportedException::forMethod(static::class, __FUNCTION__);
    }
}
