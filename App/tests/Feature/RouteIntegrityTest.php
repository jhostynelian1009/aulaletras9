<?php

namespace Tests\Feature;

use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Route as RouteFacade;
use Tests\TestCase;

/**
 * RouteIntegrityTest
 *
 * Verifies that every route registered in routes/web.php that references a
 * Controller@method pair actually has that method defined on the controller
 * class.  This catches typos like showLoginForm() vs showLogin() at the test
 * level before they reach production.
 */
class RouteIntegrityTest extends TestCase
{
    public function test_every_controller_method_declared_in_routes_exists(): void
    {
        $missing = [];

        /** @var Route $route */
        foreach (RouteFacade::getRoutes() as $route) {
            $action = $route->getAction();

            // Only check routes with a Controller@method string or [Class, method] array.
            if (! isset($action['uses']) || $action['uses'] instanceof \Closure) {
                continue;
            }

            $uses = $action['uses'];

            // Skip framework-internal routes (e.g. storage serve, Sanctum, etc.)
            if (
                str_contains($uses, 'vendor\\') ||
                str_contains($uses, 'vendor/') ||
                ! str_contains($uses, '@')
            ) {
                continue;
            }

            [$controller, $method] = explode('@', $uses, 2);

            if (! class_exists($controller)) {
                $missing[] = "Class not found: {$controller}";

                continue;
            }

            if (! method_exists($controller, $method)) {
                $missing[] = "Method not found: {$controller}@{$method} (route: {$route->uri()})";
            }
        }

        $this->assertEmpty(
            $missing,
            "The following route actions reference non-existent controller methods:\n".implode("\n", $missing)
        );
    }
}
