<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Shared\SqlCriteriaBuilder\CriteriaBuilder;

interface CriteriaBuilderInterface
{
    /**
     * Specification:
     * - Sets the SQL statement the criteria are rendered into.
     * - A `%s` placeholder in the template is rendered empty.
     *
     * @param string $sqlTemplate
     *
     * @return static
     */
    public function sql($sqlTemplate);

    /**
     * @return string
     */
    public function getSqlTemplate();

    /**
     * Specification:
     * - Sets the number of rows to select, `null` removes the limit.
     *
     * @param int|null $limit
     *
     * @return static
     */
    public function setLimit($limit);

    /**
     * Specification:
     * - Sets the number of rows to skip, `null` removes the offset.
     *
     * @param int|null $offset
     *
     * @return static
     */
    public function setOffset($offset);

    /**
     * Specification:
     * - Sets the sorting, replacing any previous one.
     *
     * @param array<string, string> $orderBy Sort direction indexed by column name.
     *
     * @return static
     */
    public function setOrderBy(array $orderBy);

    /**
     * Specification:
     * - Sets the values bound to the named parameters of the SQL template, replacing any previous ones.
     *
     * @param array<string, mixed> $parameterCollection Parameter values indexed by parameter name.
     *
     * @return static
     */
    public function setParameterCollection(array $parameterCollection);

    /**
     * Specification:
     * - Renders the SQL template followed by the ORDER BY, LIMIT and OFFSET clauses.
     * - Returns the parameters set by `setParameterCollection()` as the bound parameters.
     *
     * @return \Spryker\Shared\SqlCriteriaBuilder\CriteriaBuilder\SqlPartInterface
     */
    public function toSqlPart();
}
