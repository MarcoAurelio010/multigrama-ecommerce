<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PerfilController extends Controller
{
    public function index()
    {
        return view('cliente.index');
    }

    public function perfil($cliente)
    {
        //Trocar o 2 pelo Auth::user()->id
        $user = User::where('id', Auth::user()->id)->first();
        dd($user);

        return view('cliente.perfil.edit');
    }

    //Edita as informações do usuário, até agora apenas nome, email, imagem, telefone, cpf e senha
    public function store(Request $request)
    {
        $user = User::where('id', Auth::user()->id)->first();

        if ($request->hasFile('imagem') && $request->file('imagem')->isValid()) {
            $string = str_replace(' ', '-', $request->imagem->getClientOriginalName());
            $string = preg_replace('/[^A-Za-z0-9.-]/', '', $string);
            $path           = $string;
            $filename       = time() . $path;
            $request->file('imagem')->move('images/users', $filename);
            $user->imagem = $filename;
        }

        $user->nome = $request['name'] ?? $user->nome;
        $user->email = $request['email'] ?? $user->email;
        $user->telefone = $request['telefone'] ?? $user->telefone;
        $user->cpf = $request['cpf'] ?? $user->cpf;

        if (!empty($data['password'])) {
            if ($request['password'] == $request['password_repeat']) {
                $user->password  = Hash::make($request['password']);
            } else {
                return redirect()->back()->with(['message' => 'Senhas não coincidem.']);
            }
        }

        $user->save();

        return redirect()->back()->with(['success' => 'Usuário atualizado com sucesso.']);
    }
}
