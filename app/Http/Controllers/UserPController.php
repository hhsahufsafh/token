<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductValidation;
use App\Http\Requests\UserpValidation;
use App\Http\Resources\UserpResource;
use App\Models\Product;
use App\Models\UserP;
use Illuminate\Http\Request;

class UserPController extends Controller
{

public function createtoken(UserP $userp)
{
    $usertoken = $userp->createToken('User | Api');
    return response()->json([
        'message' => 'توکن کاربر با موفقیت صادر شد',
        'token' => $usertoken->plainTextToken,
        'user' => $userp
    ], 200);
}

    public function store(UserpValidation $userpvalidation)
    {
        $UserP= UserP::create($userpvalidation->all());
        return response()->json([
            'message' => 'create has been successfully',
            'data' => new UserpResource($UserP)
        ]);
    }

    public function show(UserP $userp)

    {

        return response()->json([
            'message' => 'sortreviews has been fetch successfully',
            'data' => new UserpResource($userp)
        ]);
    }

    public function update(UserP $userp, UserpValidation $userpvalidation)
    {
        $userp->update($userpvalidation->all());
        $userp = UserP::find($userp->id);
        return response()->json([
            'message' => 'update has been successfully',
            'data' => new UserpResource($userp)
        ]);
    }

    public function delete(UserP $userp)
    {
        $userp->delete();
        return response()->json([
            'message' => 'delete has been successfully',
            'data' => new UserpResource($userp)
        ]);
    }
}
