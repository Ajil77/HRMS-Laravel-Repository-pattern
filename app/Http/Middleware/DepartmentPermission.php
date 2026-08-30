<?php

namespace App\Http\Middleware;

use App\Models\Department;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class DepartmentPermission
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $ability): Response
    {
        // Captures '{department}' from your DELETE route, OR '{id}' from your PUT route
        $departmentRouteParam = $request->route('department') ?? $request->route('id');

        // Default fallback for 'create' or 'viewAny' actions (which have no URL parameter)
        $target = Department::class;

        if ($departmentRouteParam) {
            $target = $departmentRouteParam instanceof Department
                ? $departmentRouteParam
                : Department::findOrFail($departmentRouteParam);
        }

        if (Gate::denies($ability, $target)) {
            abort(403, 'You do not have the required department permissions.');
        }

        return $next($request);
    }
}
