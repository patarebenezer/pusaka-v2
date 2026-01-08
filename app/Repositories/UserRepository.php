<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;

class UserRepository extends BaseRepository
{
    /**
     * @param User $model
     */
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array|null $attributes
     * @return mixed
    */
    public function all($attributes = [])
    {
        return $this->model->all();
    }

    /**
     * @param array|null $attributes
     * @return mixed
    */
    public function ditjen()
    {
        return $this->model->where('level', 'ditjen')->with(['ditjen']);
    }

    
    /**
     * @param array|null $attributes
     * @return mixed
    */
    public function direktorat()
    {
        return $this->model->where('level', 'direktorat')->with(['direktorat']);
    }



    /**
     * @param array|null $attributes
     * @return mixed
    */
    public function satker()
    {
        return $this->model->where('level', 'satker')->with(['satker']);
    }


    /**
     * Get the currently authenticated user.
     *
     * @return Authenticatable|null
     */
    public function auth(): ?Authenticatable
    {
        return auth()->user();
    }

    /**
     * Register new user
     * 
     * @param array $attributes
     * @return Model
     */
    public function register(array $attributes): Model
    {
        $user = $this->model->create($attributes);
        return $user;
    }

    /**
     * Login user
     * 
     * @param array $credentials
     * @return string
     */
    public function login(array $credentials): string
    {
        return auth()->attempt($credentials);
    }

    /**
     * Logout user
     * 
     * @return void
     */
    public function logout(): void
    {
        auth()->logout();
    }
}