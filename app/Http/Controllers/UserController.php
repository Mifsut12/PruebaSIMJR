<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Controllers\LoggedUserController;

class UserController extends Controller
{
    //Función para la creación de un usuario
    public function registrar(Request $request){
        //Obtener los parametros del formulario
        $correo = $request->input('email');
        $password = $request->input('password');
        $nombre = $request->input('nombre');
        //Si tienen algun valor se procedera a procesar los datos
        if($correo != null || $password != null || $nombre != null){
            //Conectar a la base de datos y verificar que el correo es único
            if(DB::table('users')->where('email', $correo)->exists()
            ){
                return view('mensajeError')->with('mensaje','El correo ya esta escogido');
            }else{
                //Insertar en la base de datos
                DB::table('users')->insert([
                    'name' => $nombre,
                    'email' => $correo,
                    'password' => Hash::make($request->input('password')),
                    'administrador' => ($request->has('administrador'))
                ]);

                return view('mensajeExito')->with('mensaje','Operacion realizada exitosamente');
            }   
        }
    }


    //Funcion para la obtención de los datos,se pasa una variable indicando la operación a realizar
    public function consultar(){
        $usuarios = DB::table('users')->get();
        return view('verUsuarios')->with('usuarios', $usuarios)->with('operacion', 'consulta');
    }
    //Funcion para la obtención de los datos,se pasa una variable indicando la operación a realizar
    public function borrar(){
        $usuarios = DB::table('users')->get();
        return view('verUsuarios')->with('usuarios', $usuarios)->with('operacion', 'borrado');
    }
    //Funcion para la obtención de los datos,se pasa una variable indicando la operación a realizar
    public function modificar(){
        $usuarios = DB::table('users')->get();
        return view('verUsuarios')->with('usuarios', $usuarios)->with('operacion', 'modificado');
    }
    //Función dedicada a la obtención de los datos de un usuario, manda a la vista la operación a realizar
    public function especificar(string $id){
        $user = DB::table('users')->where('id',$id)->first();
        return view('datosUsuario')-> with('user', $user)->with('operacion', 'especificar');
    }
//Función dedicada a la obtención de los datos de un usuario, manda a la vista la operación a realizar
    public function especificarEliminar(string $id){
        $user = DB::table('users')->where('id',$id)->first();
        return view('datosUsuario')-> with('user', $user)->with('operacion', 'eliminar');
    }
//Función dedicada a la obtención de los datos de un usuario, manda a la vista la operación a realizar
    public function especificarActualizar(string $id){
        $user = DB::table('users')->where('id',$id)->first();
        return view('datosUsuario')-> with('user', $user)->with('operacion', 'actualizar');

    }
    //Función dedicada al borrado de un usuario
    public function eliminar (string $id){
        //Verificar que el usuario existe
        $user = DB::table('users')->where('id',$id)->first();
        //En caso de que exista
        if($user != null){
            //Borrar
            $user = DB::table('users')->where('id',$id)->delete();

            return view('mensajeExito')->with('mensaje','Operacion realizada exitosamente');
        //caso contrario
        }else{
            return view('mensajeError')->with('mensaje','El usuario especificado no existe');
        }
    }

    public function actualizar (Request $request, string $id){
        
        
        $user = User::where('id', $id)->first();

        
        $correoRepetido = User::where('email', $request->input('email'))->where('id', '!=', $id) ->exists();
        //Caso de que el correo sea el del usuario a modificar
        if($user && !$correoRepetido){
            $user->name = $request->input('nombre');
            $user->email = $request->input('email');
            $user->password = $request->input('password');
            $user->administrador = $request->has('administrador');

            $user->save();
            return view('mensajeExito')->with('mensaje','Operacion realizada exitosamente');
        }else{
            return view('mensajeError')->with('mensaje','El correo ya esta seleccionado para otro usuario');

        }

        
        
    }


    //Función dedicada al login, registra al usuario
    public function login(Request $request){
        $user = User::where('email', $request->input('email'))->first();

        if($user && Hash::check($request->input('password'), $user->password)){
            //Guardar los datos para que laravel se garantice de que el usuario ha iniciado sesión.
            Auth::login($user);
                
            return redirect()->action([LoggedUserController::class, 'menuLogin'], ['user' => $user]);
        }else{
            return view('mensajeError')->with('mensaje','El usuario especificado no existe');
        }
    }

}
