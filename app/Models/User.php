<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Notifications\ResetPasswordNotification;
use Exception;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    const TIPO_ADMIN = 1;
    const TIPO_CLIENTE = 2;
    const DIR_UPLOADS_IMAGES = 'img/uploads/profile';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'tipo',
        'nome',
        'email',
        'imagem',
        'email_verified_at',
        'password',
        'telefone',
        'cpf',
        'nascimento'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function enderecos()
    {
        return $this->hasMany(Enderecos::class, 'id_cliente');
    }

    public function enderecoEntrega()
    {
        return $this->enderecos()->where('tipo', Enderecos::DELIVERY_ADDRESS)->first();
    }

    public function enderecoCobranca()
    {
        return $this->enderecos()->where('tipo', Enderecos::BILLING_ADDRESS)->first();
    }

    public function pedidos()
    {
        return $this->hasMany(Pedidos::class, 'id_cliente');
    }

    public function isAdmin()
    {
        if ($this->tipo == self::TIPO_ADMIN) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        try {
            $user = $this->where('email', '=', request()->email)->first();
            $url = route('password.reset', ['token' => $token]) . "?email=$user->email";
            $name = filled($user) ? $user->nome : '';
            $this->notify(new ResetPasswordNotification($name, $url));
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['email' => 'Erro, sua senha não pôde ser redefinida no momento.']);
        }
    }

    /**
     * This function get first name
     * @return string $firstName
     */
    public function firstName()
    {
        $parts = explode(" ", $this->nome);
        return array_shift($parts);
    }
}
