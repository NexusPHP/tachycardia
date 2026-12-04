# Custom Time Limits

Time limits are set with the `Nexus\PHPUnit\Tachycardia\Attribute\TimeLimit` and
`Nexus\PHPUnit\Tachycardia\Attribute\NoTimeLimit` attributes.

> [!WARNING]
> The `@timeLimit` and `@noTimeLimit` annotations are deprecated. Each test that relies on them triggers a
> deprecation notice, and support will be removed in the next major version.
> See [Migrating from annotations](#migrating-from-annotations).

## Setting custom time limits per test

There will be instances that execution times of some tests will definitely exceed the configured time limit.
To prevent false positives, it is possible to provide these long-running tests with their own time limits.

You can simply add the `#[TimeLimit]` attribute to the test method with the number of seconds (figures only).
This can be higher or lower than the default time limit and will be used instead.

```php
use Nexus\PHPUnit\Tachycardia\Attribute\TimeLimit;

/**
 * This test will have a time limit of 5 seconds instead of
 * the default 1 second.
 */
#[TimeLimit(5.0)]
public function testLongRunningCodeBeingTested(): void
{
    // Logic of long running code
}
```

## Setting custom time limits per class

If you are feeling lazy and want to set a time limit applicable for the whole class, you can do so by
adding the `#[TimeLimit]` attribute to the class. This works the same way as with method-level time limits.

```php
use Nexus\PHPUnit\Tachycardia\Attribute\TimeLimit;

#[TimeLimit(3.0)]
class FooTakesLongToTest
{
    public function testOne(): void {}
    public function testTwo(): void {}
}
```

Please be guided that if both method-level and class-level time limits exist, then the method-level
time limit will take precedence.

The order of precedence is: `method-level time limit > class-level time limit > default time limit`

## Disabling time limits per test or per class

There may be instances where you do not want to include a particular test case or class from slow test
profiling. One reason is that you do not want to be burdened first of the existing slow tests and just fix
"for now" the emerging slow tests. Whatever reason that may be, you can disable the profiling by using
the `#[NoTimeLimit]` attribute. This can be placed either in the test case or in the test class.

```php
use Nexus\PHPUnit\Tachycardia\Attribute\NoTimeLimit;

// method-level disabling
final class FooTest extends \PHPUnit\Framework\TestCase
{
    #[NoTimeLimit]
    public function testExtremelySlowTest(): void {}
}

// class-level disabling
#[NoTimeLimit]
final class BarTest extends \PHPUnit\Framework\TestCase
{
    public function testSluggishTest(): void {}
}
```

Method-level disabling takes precedence from class-level disabling. Moreover, if you have a `#[NoTimeLimit]`
applied to a test case, either through the method or the class, and a custom `#[TimeLimit]` applied also to
this test case, **THE `#[NoTimeLimit]` ATTRIBUTE WILL TAKE PRECEDENCE**.

## Migrating from annotations

The `@timeLimit` and `@noTimeLimit` doc-comment annotations are deprecated in favour of attributes.
They still work, but attributes win when both are present on the same symbol.
Every test that is configured through an annotation triggers a deprecation notice, which PHPUnit lists
in its deprecation summary. If your configuration has `failOnDeprecation="true"`, these notices will
fail the run until the annotations are replaced.

| Annotation          | Attribute                          |
|---------------------|------------------------------------|
| `@timeLimit 3.0`    | `#[TimeLimit(3.0)]`                |
| `@noTimeLimit`      | `#[NoTimeLimit]`                   |

```diff
+use Nexus\PHPUnit\Tachycardia\Attribute\NoTimeLimit;
+use Nexus\PHPUnit\Tachycardia\Attribute\TimeLimit;
+
-/**
- * @timeLimit 3.0
- */
+#[TimeLimit(3.0)]
 class FooTakesLongToTest
 {
-    /**
-     * @noTimeLimit
-     */
+    #[NoTimeLimit]
     public function testOne(): void {}
 }
```
