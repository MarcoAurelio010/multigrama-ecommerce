<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Database\Eloquent\Collection;

class UserService extends AbstractService
{
    /** @var UserRepository */
    public $userRepository;

    /**
     * UserService constructor
     * @param UserRepository
     */
    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
        parent::__construct($userRepository);
    }


    /**
     * @param string $field
     * @param string $operator
     * @param string|int $value
     * @param bool $returnBuilder
     * @param Builder $queryBuilder
     * @return Collection
     */
    public function where(string $field, string $operator, $value, bool $returnBuilder = false, $queryBuilder = null)
    {
        if (blank($queryBuilder)) {
            $queryBuilder = $this->userRepository->query();
        }
        $queryBuilder->where($field, $operator, $value);

        if ($returnBuilder) {
            return $queryBuilder;
        }
        return $this->userRepository->getQuery($queryBuilder);
    }

    /**
     * @param User $user
     * @return User
     */
    public function save(User $user)
    {
        $user->cpf = preg_replace("/[^0-9]/", "", $user->cpf);
        $user->telefone = preg_replace("/[^0-9]/", "", $user->telefone);
        return $this->userRepository->save($user);
    }

    /**
     * @param Model|int $model
     */
    public function delete($user)
    {
        if (is_int($user)) {
            $user = $this->find($user);
        }
        if (blank($user)) {
            return null;
        }
        if (filled($user->imagem)) {
            /** @var User $user */
            $path = $user::DIR_UPLOADS_IMAGES . '/' . $user->imagem;
            if (file_exists($path)) {
                unlink($path);
            }
        }
        return parent::delete($user);
    }

    /**
     * @param Model|int $model
     */
    public function update($user, $data)
    {
        if (is_int($user)) {
            $user = $this->find($user);
        }
        if (blank($user)) {
            return null;
        }
        if (isset($data['imagem']) && $data['imagem'] !== null && filled($user->imagem)) {
            if ($user->imagem !== $data['imagem']) {
                /** @var User $user */
                $path = $user::DIR_UPLOADS_IMAGES . '/' . $user->imagem;
                if (file_exists($path)) {
                    unlink($path);
                }
            }
        }
        return parent::update($user, $data);
    }

    /** 
     * Validate cpf
     * @param string $cpf
     * @return bool
     */
    public function validateDocumentId($cpf)
    {

        // Extrai somente os números
        $cpf = preg_replace('/[^0-9]/is', '', $cpf);

        // Verifica se foi informado todos os digitos corretamente
        if (strlen($cpf) != 11) {
            return false;
        }

        // Verifica se foi informada uma sequência de digitos repetidos. Ex: 111.111.111-11
        if (preg_match('/(\d)\1{10}/', $cpf)) {
            return false;
        }

        // Faz o calculo para validar o CPF
        for ($t = 9; $t < 11; $t++) {
            for ($d = 0, $c = 0; $c < $t; $c++) {
                $d += $cpf[$c] * (($t + 1) - $c);
            }
            $d = ((10 * $d) % 11) % 10;
            if ($cpf[$c] != $d) {
                return false;
            }
        }
        return true;
    }

    public function validateFullName($name)
    {
        if(blank($name)){
            return false;
        }
        $fullName = explode(" ", $name);
        foreach ($fullName as $key => $name) {
            if (blank($name)) {
                unset($fullName[$key]);
            }
        }
        if (count($fullName) > 1) {
            return true;
        }
        return false;
    }
}
