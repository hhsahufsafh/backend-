<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserpResource;
use App\Models\User;
use App\Models\Userp;
use Illuminate\Http\Request;

class UserpController extends Controller
{
    public function store(UserpValidation $userpvalidation)
    {
        $UserP= Userp::create($userpvalidation->all());
        return response()->json([
            'message' => 'create has been successfully',
            'data' => new UserpResource($UserP)
        ]);
    }

    public function show(UserP $userp)

    {

        return response()->json([
            'message' => 'sortreviews has been fetch successfully',
            'data' =>new UserpResource($userp)
        ]);
    }

    public function update(UserP $userp, UserpValidation $userpValidation)
    {
        $userp->update($userpValidation->all());
        $userp = UserP::find($userp->id);
        return response()->json([
            'message' => 'update has been successfully',
            'data' =>new UserpResource($userp)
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
