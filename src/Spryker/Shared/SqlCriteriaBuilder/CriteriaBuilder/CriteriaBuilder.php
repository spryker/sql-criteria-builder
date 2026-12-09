<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Shared\SqlCriteriaBuilder\CriteriaBuilder;

use Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException;

/**
 * Supports only the methods of CriteriaBuilderInterface.
 * The remaining public methods of the former everon/criteria-builder implementation are kept so that callers get a
 * MethodNotSupportedException explaining the migration path instead of an undefined method error.
 *
 * @SuppressWarnings(PHPMD.TooManyPublicMethods)
 * @SuppressWarnings(PHPMD.ExcessiveClassComplexity)
 */
class CriteriaBuilder implements CriteriaBuilderInterface
{
    public const string GLUE_AND = 'AND';

    public const string GLUE_OR = 'OR';

    protected const string DEFAULT_SQL_TEMPLATE = 'WHERE %s';

    protected ?int $limit = null;

    protected ?int $offset = null;

    /**
     * @var array<string, string>
     */
    protected array $orderBy = [];

    protected string $sqlTemplate = self::DEFAULT_SQL_TEMPLATE;

    /**
     * @var array<string, mixed>
     */
    protected array $parameterCollection = [];

    /**
     * {@inheritDoc}
     */
    public function sql($sqlTemplate)
    {
        $this->sqlTemplate = $sqlTemplate;

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function getSqlTemplate()
    {
        return $this->sqlTemplate;
    }

    /**
     * {@inheritDoc}
     */
    public function setLimit($limit)
    {
        $this->limit = $limit === null ? null : (int)$limit;

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function setOffset($offset)
    {
        $this->offset = $offset === null ? null : (int)$offset;

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function setOrderBy(array $orderBy)
    {
        $this->orderBy = $orderBy;

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function setParameterCollection(array $parameterCollection)
    {
        $this->parameterCollection = $parameterCollection;

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function toSqlPart()
    {
        $sqlClauses = array_filter([
            $this->buildSelectSql(),
            $this->buildOrderBySql(),
            $this->buildLimitOffsetSql(),
        ]);

        return new SqlPart(implode(' ', $sqlClauses), $this->parameterCollection);
    }

    protected function buildSelectSql(): string
    {
        // The default template is a bare WHERE clause, which renders to nothing without where conditions.
        if ($this->sqlTemplate === static::DEFAULT_SQL_TEMPLATE) {
            return '';
        }

        return trim(sprintf($this->sqlTemplate, ''));
    }

    protected function buildOrderBySql(): string
    {
        if ($this->orderBy === []) {
            return '';
        }

        $orderByClauses = [];
        foreach ($this->orderBy as $column => $direction) {
            $orderByClauses[] = sprintf('%s %s', $column, $direction);
        }

        return sprintf('ORDER BY %s', implode(',', $orderByClauses));
    }

    protected function buildLimitOffsetSql(): string
    {
        $limitOffsetClauses = [];

        if ($this->limit !== null) {
            $limitOffsetClauses[] = sprintf('LIMIT %d', $this->limit);
        }

        if ($this->offset !== null) {
            $limitOffsetClauses[] = sprintf('OFFSET %d', $this->offset);
        }

        return implode(' ', $limitOffsetClauses);
    }

    /**
     * @deprecated Not supported anymore, throws {@link \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException}.
     *
     * @throws \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException
     *
     * @return never
     */
    public function where(mixed $column, mixed $operator, mixed $value, mixed $glue = self::GLUE_AND)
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
    public function andWhere(mixed $column, mixed $operator, mixed $value)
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
    public function orWhere(mixed $column, mixed $operator, mixed $value)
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
    public function whereRaw(mixed $sql, mixed $value = null, mixed $customType = 'raw', mixed $glue = self::GLUE_AND)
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
    public function andWhereRaw(mixed $sql, mixed $value = null, mixed $customType = 'raw')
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
    public function orWhereRaw(mixed $sql, mixed $value = null, mixed $customType = 'raw')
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
    public function getCurrentContainer()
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
    public function setCurrentContainer(mixed $container)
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
    public function getContainerCollection()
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
    public function setContainerCollection(mixed $containerCollection)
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
    public function getGlue()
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
    public function resetGlue()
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
    public function glueByAnd()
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
    public function glueByOr()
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
    public function getGroupBy()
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
    public function setGroupBy(mixed $groupBy)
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
    public function getLimit()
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
    public function getOffset()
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
    public function getOrderBy()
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
    public function appendContainerCollection(mixed $containerCollectionToMerge, mixed $glue = self::GLUE_AND)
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
    public static function getOperatorClassNameBySqlOperator(mixed $sqlOperator)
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
    public static function registerOperator(mixed $sqlType, mixed $operatorClassName)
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
    public static function randomizeParameterName(mixed $name)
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
    public function getOffsetLimitSql()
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
    public function getOrderByAndSortSql()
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
    public function getGroupBySql()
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
    public static function getOperatorCollection()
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
    public function resetParameterCollection()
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
    public function getParameterCollection()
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
    public function setParameter(mixed $name, mixed $value)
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
    public function getParameter(mixed $name)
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

    /**
     * @deprecated Not supported anymore, throws {@link \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException}.
     *
     * @throws \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException
     *
     * @return never
     */
    public function getCriteriaBuilderFactoryWorker()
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
    public function setCriteriaBuilderFactoryWorker(mixed $criteriaBuilderFactoryWorker)
    {
        throw MethodNotSupportedException::forMethod(static::class, __FUNCTION__);
    }

    /**
     * @deprecated Not supported anymore, throws {@link \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException}.
     *
     * @throws \Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException
     *
     * @return string
     */
    public function __toString(): string
    {
        throw MethodNotSupportedException::forMethod(static::class, __FUNCTION__);
    }
}
