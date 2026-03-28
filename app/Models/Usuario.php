<?php
    namespace App\Models;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Foundation\Auth\User as Authenticatable;

    class Usuario extends Authenticatable
    {
        protected $table = 'usuarios';
        protected $fillable = ['email', 'telefono', 'rol'];
        public $timestamps = false;
        
        public function getAuthPassword()
        {
            return $this->password; 
        }
    }
