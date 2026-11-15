<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use app\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index(){
        $pendingUsers = User::where('is_active', false)->get();//solo los pend. de aprobar
        $users = User::all(); //muestra todos los usuarios
        return view('admin.dashboard', compact('pendingUsers', 'users'));
    }
    
    public function approve(User $user){
        $user->update(['is_active' => true]);
        return redirect()->route('admin.dashboard')->with('status','¡Usuario aprobado correctamente!');
    }

    public function destroy(User $user){
        // 1. Evitar que el administrador se borre a sí mismo por accidente
      if (Auth::id() === $user->id) {
    return back()->with('error', 'No puedes borrar tu propia cuenta.');
}
        // 2. Si el usuario a eliminar es un productor, limpiamos sus productos e imágenes
        if ($user->role === 'producer') {
            foreach($user->products as $product){
                if($product->image && file_exists(public_path($product->image))){
                    File::delete(public_path($product->image));
                }
            }            
        // Borramos los productos de la base de datos asociados a este productor        
        $user->products()->delete();
        }

    // 3. Borramos al usuario definitivamente
    $user->delete();

    return redirect()->route('admin.dashboard')->with('status','Usuario y sus productos asociados eliminados correctamente');
    }
}
