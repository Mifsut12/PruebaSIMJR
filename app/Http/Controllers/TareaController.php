<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Tarea;
class TareaController extends Controller
{
    public function tarea(Request $request){
        //Permisos para realizar la función Logueado y ser administrador
        

        if (Auth::check() && Auth::user()->administrador == 1){
            $idProyecto = $request->input('id');
            $proyecto = DB::table('proyectos')->where('id', $idProyecto)->first();

            return view('Tarea')->with('proyecto', $proyecto);
        }else{
            return view('mensajeError')->with('mensaje','Acceso denegado por falta de privilegios');
        }
    }


    public function nuevaTarea(Request $request){
        if (Auth::check() && Auth::user()->administrador == 1){

            $email = $request->input('div-inicioDeSesion-form-input-email');
            $idProyecto = $request->input('id');
            $titulo = $request->input('div-inicioDeSesion-form-input-titulo');

            $userResponsable = DB::table('users')->where('email', $email)->first();

            $proyecto = DB::table('proyectos')->where('id', $idProyecto)->first();

            
            if($userResponsable && $proyecto){
            DB::table('tarea')->insert([
                'Titulo' => $titulo,
                'user_email' => $userResponsable->id,
                'Duracion' => 0,
                'proyecto_id' => $proyecto->id
            ]);

                return view('mensajeExito')->with('mensaje', 'Operación realizada con exito');
            }else{
                return view('mensajeError')->with('mensaje', 'Datos errorneos proyecto o usuario inexistente');
            }
        
            return view('mensajeError')->with('mensaje', 'La fecha de finalización va antes que la fecha de inicio');
            
        }else{
            return view('mensajeError')->with('mensaje', 'No tiene los permisos para realizar esta operación');
        }
    
    }


    public function tareasUsuario(){
    if (Auth::check()){

        $tareas = Tarea::where('user_email', Auth::id())->get();
        

        return view('TareaUsuario')->with('tareas', $tareas);
            
        }else{
            return view('mensajeError')->with('mensaje', 'No tiene los permisos para realizar esta operación');
        }
    
    }
}
