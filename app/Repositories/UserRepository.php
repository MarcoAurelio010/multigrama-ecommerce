<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class UserRepository extends RepositoryAbstract
{
    /**
     * UserRepository constructor
     * @param User $user
     */
    public function __construct(User $user)
    {
        parent::__construct($user);
    }

    /**
     * @return Builder $queryBuilder
     */
    public function query()
    {
        return $this->model->query();
    }

    /**
     * @return Collection
     */
    public function getQuery($queryBuilder)
    {
        return $queryBuilder->get();
    }

    /**
     * @param User $user
     * @return User
     */
    public function save(User $user)
    {
        $user->save();
        $user->refresh();
        return $user;
    }
}
