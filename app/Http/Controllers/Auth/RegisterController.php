<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make(
            $data,
            [
                'nome' => ['required', 'max:180'],
                'email' => ['required', 'email', 'unique:users'],
                'password' => ['required', 'min:8'],
                'password_confirm' => ['required', 'same:password'],
            ],
            [
                'nome.required' => 'Nome é obrigatório.',
                'nome.max' => 'Insira um nome de no máximo 180 caracteres.',
                'email.required' => 'E-Mail é obrigatório.',
                'email.email' => 'Insira um email válido.',
                'email.unique' => 'Este email já está em uso.',
                'password.required' => 'Senha é obrigatória.',
                'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
                'password_confirm.required' => 'Confirmar a senha é obrigatório.',
                'password_confirm.same' => 'Senhas não conferem.',
            ]
        );
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'nome' => $data['nome'],
            'tipo' => 2,
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }

    /**
     * The user has been registered.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function registered(Request $request, $user)
    {
        $checkout = array_key_exists('checkout', $request->all()) ? $request->checkout : 0;
        if ($checkout) {
            return redirect()->route('checkout');
        }
        return redirect($this->redirectTo);
    }
}
