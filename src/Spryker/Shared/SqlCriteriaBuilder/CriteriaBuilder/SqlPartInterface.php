<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Shared\SqlCriteriaBuilder\CriteriaBuilder;

interface SqlPartInterface
{
    /**
     * @return string
     */
    public function getSql();

    /**
     * @return array<string, mixed> Bound parameter values indexed by parameter name.
     */
    public function getParameters();
}
