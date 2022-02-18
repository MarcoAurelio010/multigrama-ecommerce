<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PerfilController extends Controller
{
    /** @var UserService */
    public $userService;

    /**
     * PerfilController constructor
     */
    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function edit(int $id)
    {
        $user = $this->userService->find($id);
        return view('admin.user')->with(compact('user'));
    }

    public function update(int $id, Request $request)
    {
        try {
            $data = [];
            $user = $this->userService->find($id);
            if (blank($user)) {
                throw new Exception("Usuário não encontrado.", 1);
            }

            if (array_key_exists('nome', $request->all()) && filled($request->nome)) {
                $data['nome'] = $request->nome;
            }
            if (array_key_exists('email', $request->all()) && filled($request->email)) {
                if ($user->email !== $request->email) {
                    $usersEmailsRepeat = $this->userService->where('email', '=', $request->email);
                    if (count($usersEmailsRepeat) > 0) {
                        throw new Exception("Email já está em uso.", 1);
                    }
                    $data['email'] = $request->email;
                }
            }
            if ($request->hasFile('imagem') && $request->file('imagem')->isValid()) {
                $string = str_replace(' ', '-', $request->imagem->getClientOriginalName());
                $string = preg_replace('/[^A-Za-z0-9.-]/', '', $string);
                $path           = $string;
                $filename       = time() . $path;
                $request->file('imagem')->move(User::DIR_UPLOADS_IMAGES, $filename);
                $data['imagem'] = $filename;
            }

            if (filled($request['new_password'])) {
                if ($request['new_password'] == $request['password_repeat']) {
                    $data['password'] = Hash::make($request['new_password']);
                } else {
                    throw new Exception('Senhas não coincidem.', 1);
                }
            }
            $user = $this->userService->update($user, $data);
            session()->flash('success', 'Usuário atualizado com sucesso.');
            return redirect()->route('admin.profile.edit', ['user' => $user->id]);
        } catch (Exception $e) {
            session()->flash('errors', [$e->getMessage()]);
            return redirect()->back();
        }


    }
}
