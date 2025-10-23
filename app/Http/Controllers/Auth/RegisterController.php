<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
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
    protected $redirectTo = '/dashboard';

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
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'role' => ['required', 'in:admin,guru,siswa'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];

        // Tambahkan validasi khusus berdasarkan role
        if ($data['role'] === 'siswa') {
            $rules['nisn'] = ['required', 'string', 'max:20'];
            $rules['kelas'] = ['required', 'string', 'max:50'];
            $rules['jurusan'] = ['required', 'string', 'max:50'];
        } elseif ($data['role'] === 'guru') {
            $rules['kode_guru'] = ['required', 'string', 'max:20', 'unique:gurus'];
        }

        return Validator::make($data, $rules);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
        ]);

        // Buat record tambahan berdasarkan role
        if ($data['role'] === 'siswa') {
            \App\Models\Siswa::create([
                'id_user' => $user->id,
                'nisn' => $data['nisn'],
                'kelas' => $data['kelas'],
                'jurusan' => $data['jurusan'],
            ]);
        } elseif ($data['role'] === 'guru') {
            \App\Models\Guru::create([
                'id_user' => $user->id,
                'kode_guru' => $data['kode_guru'],
            ]);
        }

        return $user;
    }
}
