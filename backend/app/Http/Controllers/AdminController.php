<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Services\AdminService;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    protected AdminService $service;

    public function __construct(AdminService $service)
    {
        $this->service = $service;
    }

    public function dashboard(Request $request)
    {
        $data = $this->service->getDashboardData(10);

        return response()->json([
            'users' => UserResource::collection($data['users']),
            'stats' => $data['stats'],
        ]);
    }
}