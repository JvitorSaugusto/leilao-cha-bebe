<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAdminUserRequest;
use App\Models\User;

class AdminUserApiController extends Controller
{
    public function index()
    {
        return response()->json(User::where('is_admin', true)->get());
    }

    public function store(StoreAdminUserRequest $request)
    {
        $data = $request->validated();
        $data['is_admin'] = true;
        $data['avatar_seed'] = $data['name'];
        $admin = User::create($data);

        return response()->json($admin, 201);
    }
}