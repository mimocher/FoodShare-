<?php
namespace Tests\Unit;
use App\Support\DatabaseInstallPlan;
use PHPUnit\Framework\TestCase;

final class DatabaseInstallPlanTest extends TestCase
{
    public function test_plan_orders_foreign_keys_and_targets_only_the_new_database(): void
    {
        $plan = DatabaseInstallPlan::build(dirname(__DIR__, 2).'/database/schema', 'foodshare_laravel');
        $this->assertCount(37, $plan);
        $created = [];
        foreach ($plan as $object) {
            $this->assertStringNotContainsString('`foodshare`.', $object['sql']);
            $this->assertDoesNotMatchRegularExpression('/\b(?:INSERT|DROP|TRUNCATE|DEFINER)\b/i', $object['sql']);
            if ($object['type'] === 'table') {
                preg_match_all('/REFERENCES `([a-z_]+)`/', $object['sql'], $matches);
                foreach ($matches[1] as $dependency) {
                    $this->assertContains($dependency, $created);
                }
                $created[] = $object['name'];
            } else {
                $this->assertStringContainsString('SQL SECURITY INVOKER', $object['sql']);
            }
        }
        $this->assertCount(23, $created);
    }

    public function test_test_database_views_cannot_target_the_main_database(): void
    {
        $plan = DatabaseInstallPlan::build(dirname(__DIR__, 2).'/database/schema', 'foodshare_laravel_test');
        foreach ($plan as $object) {
            if ($object['type'] === 'view') {
                $this->assertStringNotContainsString('`foodshare_laravel`.', $object['sql']);
                $this->assertStringContainsString('`foodshare_laravel_test`.', $object['sql']);
            }
        }
    }
    public function test_original_database_is_refused(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        DatabaseInstallPlan::build(dirname(__DIR__, 2).'/database/schema', 'foodshare');
    }

    public function test_nonempty_database_is_refused_before_ddl(): void
    {
        $this->expectException(\RuntimeException::class);
        DatabaseInstallPlan::assertEmpty(['existing_table']);
    }
}
