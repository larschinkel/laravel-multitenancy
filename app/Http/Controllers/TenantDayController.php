<?php

namespace App\Http\Controllers;

use App\Models\Day;
use Illuminate\Contracts\View\View;

class TenantDayController extends Controller
{
    public function index(): View
    {
        return view('tenant.index', [
            'tenantId' => (string) tenant('id'),
            'days' => Day::query()->orderBy('date')->get(),
        ]);
    }

    public function barIndex(): View
    {
        if ((string) tenant('id') !== 'bar') {
            abort(404);
        }

        $barDayModel = 'App\\Models\\Tenants\\Bar\\Day';

        return view('tenant.bar.index', [
            'tenantId' => (string) tenant('id'),
            'days' => $barDayModel::query()->orderBy('date')->get(),
        ]);
    }
}