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
class CriteriaBuilderDependencyContainer
{
    /**
     * @deprecated Not supported anymore, throws {@link \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException}.
     *
     * @throws \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException
     *
     * @return never
     */
    public function inject(mixed $receiverClassName, mixed $receiverInstance)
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
    public function injectOnce(mixed $receiverClassName, mixed $receiverInstance)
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
    public function isFactoryRequired(mixed $className)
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
    public function register(mixed $name, mixed $serviceClosure)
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
    public function propose(mixed $name, mixed $serviceClosure)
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
    public function resolve(mixed $name)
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
    public function isInjected(mixed $className)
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
    public function isRegistered(mixed $name)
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
    public function getServiceDefinitionCollection()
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
    public function getClassDependencyCollection()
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
    public function getServiceCollection()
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
    public function getRequireFactoryCollection()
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
    public function getInjectedCollection()
    {
        throw MethodNotSupportedException::forMethod(static::class, __FUNCTION__);
    }
}
