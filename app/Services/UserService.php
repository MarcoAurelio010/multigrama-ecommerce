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
            if($user->imagem !== $data['imagem']){
                /** @var User $user */
                $path = $user::DIR_UPLOADS_IMAGES . '/' . $user->imagem;
                if (file_exists($path)) {
                    unlink($path);
                }
            }
        }
        return parent::update($user, $data);
    }
}
