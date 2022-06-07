<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Auth;
use Intervention\Image\ImageManagerStatic as Image;

class UsersController extends Controller
{
    public function index(Request $request){
        $paginas = $request->input('paginas');
        if($paginas == null){
            $paginas = 10;
        }
        $procure = $request->input('procure');
        $users = User::where('tipo', 1)->where('id', '!=', Auth::User()->id)
                    ->where(function($users) use ($procure) {
                        if(isset($procure)){
                            $users->where('name', 'LIKE', '%'.$procure.'%');
                        }
                    })
                    ->paginate($paginas)->appends(request()->query());
        $users_count = User::where('tipo', 1)->where('id', '!=', Auth::User()->id)->count();

        return view('admin.users.index')->with(compact('users', 'users_count', 'procure', 'paginas'));
    }

    //parametro id opcional, default = null
    public function edit($id = null){
        if(isset($id)){
            $user = User::where('id', $id)->first();
            return view('admin.users.edit')->with(compact('user'));
        }
        return view('admin.users.edit');
    }

    public function save(Request $request){
        $current = auth()->user();

        if(!empty($request['id'])){
            $user = User::where('id', $request['id'])->first();
        } else {
            $user = new User();
            $user->tipo       = 1;
            $user->created_by = $current->id;
        }
        $found = User::where('email', $request['email'])->first();
        if(!empty($found) && $found->id != $user->id){
            $request->session()->flash('message', 'E-Mail já existente.');
            return redirect()->route('admin.users.edit');
        }

        if(!empty($request['password'])){
            if($request['password'] == $request['password_repeat']){
                $user->password  = Hash::make($request['password']);
            }else{
                return redirect()->back()->with(['message' => 'Senhas não coincidem.']);
            }
        } else {
            $user->password  = Hash::make(User::DEFAULT_PASSWORD);
        }

        $user->name             = $request['name'];
        $user->email            = $request['email'];
        if($request->hasFile('imagem') && $request->file('imagem')->isValid()){
            $string = str_replace(' ', '-', $request->imagem->getClientOriginalName());
            $string = preg_replace('/[^A-Za-z0-9.-]/', '', $string);
            $path           = $string;
            $filename       = time() . $path;
            Image::make($request->file('imagem')->getRealPath())->orientate()->resize(1920, 500, function ($c) {
                $c->aspectRatio();
                $c->upsize();
            })->save(User::DIR_UPLOADS_IMAGES . '/' . $filename);
            $user->imagem = $filename;
        }
        $user->save();

        return redirect()->route('admin.users');
    }

    public function remove($id){
        $user = User::where('id', $id)->delete();
        return redirect()->route('admin.users');
    }
}
