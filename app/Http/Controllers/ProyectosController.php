<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Tarea;
use Illuminate\Support\Carbon;


class ProyectosController extends Controller
{
    public function proyecto(){
        //Permisos para realizar la función Logueado y ser administrador
        if (Auth::check() && Auth::user()->administrador == 1){
            return view('crearProyecto');
        }else{
            return view('mensajeError')->with('mensaje','Acceso denegado por falta de privilegios');
        }
    }


    public function crearProyecto(Request $request){
        
    
        if (Auth::check() && Auth::user()->administrador == 1){

            //Validacion de los datos, la fecha de finalización no puede ser inferior a la de comienzo y el participante debe estar registrado en la base de datos.

            $titulo = $request->input('form-proyecto-titulo');
            $fechaInicio = Carbon::parse($request->input('form-proyecto-fechaInicio'))->format('Y-m-d');
            $fechaFin = Carbon::parse($request->input('form-proyecto-fechaFin'))->format('Y-m-d');
            


            $userParticipante = DB::table('users')->where('email', Auth::user()->email)->first();

            if($fechaInicio <= $fechaFin){
                if($userParticipante){
                DB::table('proyectos')->insert([
                    'created_at' => $fechaInicio,
                    'user_email' => Auth::user()->id,
                    'titulo' => $titulo,
                    'fechaFinalizacion' => $fechaFin,
                    'TiempoGlobal' => 0
                ]);

                    return view('mensajeExito')->with('mensaje', 'Operación realizada con exito');
                }else{
                    return view('mensajeError')->with('mensaje', 'Se esta asignando la Proyecto a un usuario que no esta registrado en el sistema');
                }
            }else{
                return view('mensajeError')->with('mensaje', 'La fecha de finalización va antes que la fecha de inicio');
            }
            
           


            
        }else{
            return view('mensajeError')->with('mensaje', 'No tiene los permisos para realizar esta operación');
        }
    
    }


    public function proyectos(){
        if(Auth::check()){
            $proyectos =  DB::table('proyectos')->where('user_email',Auth::user()->id)->get();
            return view('proyecto')->with('proyectos', $proyectos);
        }else{
            return view('mensajeError')->with('mensaje', 'No tiene los permisos para realizar esta operación');
        }
    }


    public function tareas(String $id){
        if(Auth::check() && Auth::user()->administrador == 1){
            $tareas = Tarea::where('proyecto_id', $id)->get();
            return view('TareaProyecto')->with('tareas', $tareas);
        }else{
            return view('mensajeError')->with('mensaje', 'No tiene los permisos para realizar esta operación');
        }
    }
}
