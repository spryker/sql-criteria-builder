<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Shared\SqlCriteriaBuilder\CriteriaBuilder;

use Codeception\Test\Unit;
use Spryker\Shared\SqlCriteriaBuilder\CriteriaBuilder\CriteriaBuilder;
use Spryker\Shared\SqlCriteriaBuilder\CriteriaBuilder\CriteriaBuilderDependencyContainer;
use Spryker\Shared\SqlCriteriaBuilder\CriteriaBuilder\CriteriaBuilderFactory;
use Spryker\Shared\SqlCriteriaBuilder\CriteriaBuilder\CriteriaBuilderFactoryWorker;
use Spryker\Shared\SqlCriteriaBuilder\CriteriaBuilder\CriteriaBuilderInterface;
use Spryker\Shared\SqlCriteriaBuilder\CriteriaBuilder\SqlPart;
use Spryker\Shared\SqlCriteriaBuilder\Exception\MethodNotSupportedException;
use SprykerTest\Shared\SqlCriteriaBuilder\SqlCriteriaBuilderSharedTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Shared
 * @group SqlCriteriaBuilder
 * @group CriteriaBuilder
 * @group CriteriaBuilderTest
 * Add your own group annotations below this line
 */
class CriteriaBuilderTest extends Unit
{
    protected const string SQL_TEMPLATE = 'SELECT * FROM spy_testing_table';

    /**
     * Public methods of the former everon/criteria-builder `CriteriaBuilderInterface` (and its parent interfaces).
     *
     * @var list<string>
     */
    protected const array FORMER_CRITERIA_BUILDER_METHODS = [
        'where', 'andWhere', 'orWhere', 'whereRaw', 'andWhereRaw', 'orWhereRaw',
        'getCurrentContainer', 'setCurrentContainer', 'getContainerCollection', 'setContainerCollection',
        'getGlue', 'resetGlue', 'glueByAnd', 'glueByOr', 'getGroupBy', 'setGroupBy',
        'getLimit', 'setLimit', 'getOffset', 'setOffset', 'getOrderBy', 'setOrderBy',
        'getSqlTemplate', 'sql', 'toSqlPart', 'appendContainerCollection',
        'getOperatorClassNameBySqlOperator', 'registerOperator', 'randomizeParameterName',
        'getOffsetLimitSql', 'getOrderByAndSortSql', 'getGroupBySql', 'getOperatorCollection',
        'resetParameterCollection', 'getParameterCollection', 'setParameterCollection', 'setParameter', 'getParameter',
        'toArray', '__toString', 'getCriteriaBuilderFactoryWorker', 'setCriteriaBuilderFactoryWorker',
    ];

    protected SqlCriteriaBuilderSharedTester $tester;

    public function testToSqlPartAppendsOrderByLimitAndOffsetToSqlTemplate(): void
    {
        // Arrange
        $criteriaBuilder = (new CriteriaBuilder())->sql(static::SQL_TEMPLATE)
            ->setOrderBy(['id' => 'ASC', 'name' => 'DESC'])
            ->setLimit(10)
            ->setOffset(20);

        // Act
        $sqlPart = $criteriaBuilder->toSqlPart();

        // Assert
        $this->assertSame(static::SQL_TEMPLATE . ' ORDER BY id ASC,name DESC LIMIT 10 OFFSET 20', $sqlPart->getSql());
        $this->assertSame([], $sqlPart->getParameters());
    }

    public function testToSqlPartReturnsPlainSqlTemplateWhenLimitAndOffsetAreReset(): void
    {
        // Arrange
        $criteriaBuilder = (new CriteriaBuilder())->sql(static::SQL_TEMPLATE)->setLimit(10)->setOffset(20);
        $criteriaBuilder->setLimit(null)->setOffset(null);

        // Act
        $sqlPart = $criteriaBuilder->toSqlPart();

        // Assert
        $this->assertSame(static::SQL_TEMPLATE, $sqlPart->getSql());
    }

    public function testToSqlPartReturnsOffsetWithoutLimitWhenOnlyOffsetIsSet(): void
    {
        // Arrange
        $criteriaBuilder = (new CriteriaBuilder())->sql(static::SQL_TEMPLATE)->setOffset(5);

        // Act
        $sqlPart = $criteriaBuilder->toSqlPart();

        // Assert
        $this->assertSame(static::SQL_TEMPLATE . ' OFFSET 5', $sqlPart->getSql());
    }

    public function testGetSqlTemplateReturnsTemplateSetBySql(): void
    {
        // Arrange
        $criteriaBuilder = new CriteriaBuilder();

        // Act
        $criteriaBuilder->sql(static::SQL_TEMPLATE);

        // Assert
        $this->assertSame(static::SQL_TEMPLATE, $criteriaBuilder->getSqlTemplate());
    }

    public function testToSqlPartReturnsParametersSetByParameterCollection(): void
    {
        // Arrange
        $parameters = ['fk_locale' => 66, 'item_type' => 'product_abstract'];
        $criteriaBuilder = (new CriteriaBuilder())->sql(static::SQL_TEMPLATE)->setParameterCollection($parameters);

        // Act
        $sqlPart = $criteriaBuilder->toSqlPart();

        // Assert
        $this->assertSame($parameters, $sqlPart->getParameters());
    }

    public function testBuildCriteriaBuilderReturnsNewCriteriaBuilder(): void
    {
        // Act
        $criteriaBuilder = (new CriteriaBuilderFactoryWorker())->buildCriteriaBuilder();

        // Assert
        $this->assertInstanceOf(CriteriaBuilderInterface::class, $criteriaBuilder);
    }

    public function testCriteriaBuilderKeepsEveryFormerPublicMethod(): void
    {
        // Act
        $missingMethods = array_filter(
            static::FORMER_CRITERIA_BUILDER_METHODS,
            fn (string $methodName): bool => !method_exists(CriteriaBuilder::class, $methodName),
        );

        // Assert
        $this->assertSame([], array_values($missingMethods));
    }

    /**
     * @dataProvider unsupportedMethodDataProvider
     */
    public function testUnsupportedMethodThrowsExceptionNamingMethodAndMigrationPath(
        callable $unsupportedMethodCall,
        string $expectedMethodReference
    ): void {
        // Expect
        $this->expectException(MethodNotSupportedException::class);
        $this->expectExceptionMessageMatches(sprintf(
            '/%s.*re-implement.*spryker\/sql-criteria-builder:1\.0\.4/s',
            preg_quote($expectedMethodReference, '/'),
        ));

        // Act
        $unsupportedMethodCall();
    }

    /**
     * @return array<string, array{callable, string}>
     */
    public static function unsupportedMethodDataProvider(): array
    {
        return [
            'criteria builder where()' => [
                fn () => (new CriteriaBuilder())->where('id', '=', 1),
                CriteriaBuilder::class . '::where()',
            ],
            'criteria builder setParameter()' => [
                fn () => (new CriteriaBuilder())->setParameter('id', 1),
                CriteriaBuilder::class . '::setParameter()',
            ],
            'criteria builder getLimit()' => [
                fn () => (new CriteriaBuilder())->getLimit(),
                CriteriaBuilder::class . '::getLimit()',
            ],
            'criteria builder static registerOperator()' => [
                fn () => CriteriaBuilder::registerOperator('=', 'Operator'),
                CriteriaBuilder::class . '::registerOperator()',
            ],
            'criteria builder setCriteriaBuilderFactoryWorker()' => [
                fn () => (new CriteriaBuilder())->setCriteriaBuilderFactoryWorker(new CriteriaBuilderFactoryWorker()),
                CriteriaBuilder::class . '::setCriteriaBuilderFactoryWorker()',
            ],
            'sql part setSql()' => [
                fn () => (new SqlPart(static::SQL_TEMPLATE, []))->setSql(static::SQL_TEMPLATE),
                SqlPart::class . '::setSql()',
            ],
            'factory worker buildSqlPart()' => [
                fn () => (new CriteriaBuilderFactoryWorker())->buildSqlPart(static::SQL_TEMPLATE, []),
                CriteriaBuilderFactoryWorker::class . '::buildSqlPart()',
            ],
            'factory injectDependencies()' => [
                fn () => (new CriteriaBuilderFactory())->injectDependencies(CriteriaBuilder::class, new CriteriaBuilder()),
                CriteriaBuilderFactory::class . '::injectDependencies()',
            ],
            'dependency container resolve()' => [
                fn () => (new CriteriaBuilderDependencyContainer())->resolve('service'),
                CriteriaBuilderDependencyContainer::class . '::resolve()',
            ],
        ];
    }
}
