<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Auth;
class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('webmaster');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()//consultation liste user
    {
        $users=User::all();//= select*from user
        return view ('webmaster.listeuser',compact('users'));
    }                                  

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view ('webmaster.ajoutuser');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
       
       $post=new User;
       $post->name=$request->name;
       $post->email=$request->email;
       $post->phone=$request->phone;
       $post->password=Hash::make($request['password']);
       $post->save();
       return back()->with('success','utilisateur ajoutées avec succées .');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $post = User::find($id);
        return view('webmaster.edit',compact('post'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $post = User::find($id);
        $post->name=$request->name;
        $post->email=$request->email;
        $post->phone=$request->phone;
        $post->save();
        return redirect('/listeuser')->with('success','utilisateur modifier avec succées .');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user=User::find($id);
        $user->delete();
        return back()->with('success','utilisateur supprimer avec succées .');
    }
}
