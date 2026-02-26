<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(10);
        return response()->json(['users' => $users]);
    }

    public function show(User $user)
    {
        return response() ->json(['user' => UserResource::make($user)]);
    }

    public function store(StoreUserRequest $request)
    {
        $user = new User();
        $user->name = $request->string('name');
        $user->email = $request->string('email');
        $user->password = Hash::make($request->string('password'));
        $user->save();
        return response()->json(['user' => $user], 201);
    }

    public function update(UpdateUserRequest $request, User $user) 
    {
        $user -> name = $request->string('name');
        $user -> email = $request-> string('email');
        $user -> save();
        return response()->json(['user' => $user], 200);
    }

    public function destroy(User $user) 
    {
        $user->delete();
        return response() ->json(null, 204);
    }
}
