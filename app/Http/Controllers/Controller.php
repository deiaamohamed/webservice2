<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Response;
abstract class Controller
{
    //
    public function success($data,$message='',$status=200){
        return Response::json([
            'success'=>true,
            'message'=>'',
            'data'=>$data
        ],$status);
    }
       public function error($error,$message='',$status=404){
        return Response::json([
            'success'=>false,
            'message'=>'',
            'data'=>$error
        ],$status);
    }

}
