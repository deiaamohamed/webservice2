<?php

namespace App\Http\Controllers;

use App\Models\post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return $this->success(Post::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validator=Validator::make($request->all(),[
            'title'=>['required','string','max:30'],
            'content'=>['required','string','max:200']
            
        ]);
        if($validator->fails()){
            return $this->error($validator->errors()->all(),'Failed Validatoin',422);
        }
        $post=Post::create($validator->validated()+['user_id'=>auth()->id()]);
        return $this->success($post,'post has been saved',201);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $post=Post::find($id);
        if(!$post){
            return $this->error($post,"ID: {$id} not found");
        }

        return $this->success($post,'done el done');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,int $id)
    {
        //
        $post=Post::find($id);
        if(!$post){
            return $this->error($post,"ID: {$id} not found",404);
        }
                $validator=Validator::make($request->all(),[
            'title'=>['required','string','max:30'],
            'content'=>['required','string','max:200']
        ]);
        if($validator->fails()){
            return $this->error($validator->errors()->all(),'Failed Validatoin',422);
        }
        $post->update($validator->validated());
        return $this->success($post->fresh(),'post updated successfuly',201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        //
        $post=Post::find($id);
        if(!$post){
            return $this->error([],"this id: {$id} not found",404);
        }
        $post->delete();
        return $this->success($post,'post deleted successfuly',200);


    }
}
