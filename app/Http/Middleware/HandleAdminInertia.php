<?php

namespace App\Http\Middleware;

use Inertia\Middleware;
use Illuminate\Http\Request;

class HandleAdminInertia extends Middleware
{
    protected $rootView = 'inertia.admin';

    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
            'flash' => ['status' => fn () => $request->session()->get('status')],
        ]);
    }
}
