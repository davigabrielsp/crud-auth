<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function addPost(){
        return view('add-post');
    }

    public function createPost(Request $request){
        $post = new Post();
        $post->title = $request->title;
        $post->body = $request->body;
        if($post->save()){
            return back()->with('success', 'Registrado com sucesso');
        } else{
            return back()->with('error', 'Erro ao registrar');
        }
    }

    public function getPost(){
        $posts = Post::orderBy('id', 'DESC')->get();
        return view('posts', compact('posts'));
    }

    public function getPostById($id){
        $post = Post::where('id', $id)->first();
        return view('single-post', compact('post'));
    }

    public function editPost(Request $request){
        $post = Post::find($request->id);
        $post->title = $request->title;
        $post->body = $request->body;
        if($post->save()){
            return redirect()->route('getPost')->with('post_update_success', 'Atualizado com sucesso');
        }else{
            return redirect()->route('getPostById')->with('post_update_error', 'Atualizado com sucesso');
        }
    }

    public function destroyPost($id){
        Post::where('id', $id)->delete();
        return back()->with('post_delete', 'Removido com sucesso');
    }
}
