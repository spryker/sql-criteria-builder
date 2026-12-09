# SqlCriteriaBuilder Module
[![Latest Stable Version](https://poser.pugx.org/spryker/sql-criteria-builder/v/stable.svg)](https://packagist.org/packages/spryker/sql-criteria-builder)
[![Minimum PHP Version](https://img.shields.io/badge/php-%3E%3D%208.3-8892BF.svg)](https://php.net/)

SqlCriteriaBuilder renders raw PDO queries: a SQL template plus ORDER BY, LIMIT/OFFSET and bound parameters, returned as an `SqlPart`. The Collector PDO collectors and the UtilDataReader PDO batch iterator use it.

## Installation

```
composer require spryker/sql-criteria-builder
```

## Documentation

The contract is `Spryker\Shared\SqlCriteriaBuilder\CriteriaBuilder\CriteriaBuilderInterface`. Versions after 1.0.4 removed the dependency on the abandoned everon/criteria-builder library: its other methods throw `MethodNotSupportedException`. Re-implement them at project level, or require `spryker/sql-criteria-builder:1.0.4` to keep the everon-based implementation.
