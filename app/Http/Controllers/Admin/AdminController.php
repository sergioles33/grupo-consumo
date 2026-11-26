<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subscriber;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index(){
        $pendingUsers = User::where('is_active', false)->get();//solo los pend. de aprobar
        $users = User::all(); //muestra todos los usuarios
        $subscribers = Subscriber::orderByRaw("FIELD(status, 'pending', 'approved')")
            ->latest()
            ->get();

        return view('admin.dashboard', compact('pendingUsers', 'users', 'subscribers'));
    }
    
    public function approve(User $user){
        $user->update(['is_active' => true]);
        return redirect()->route('admin.dashboard')->with('status','¡Usuario aprobado correctamente!');
    }

    public function editUser(User $user)
{
    return view('admin.users.edit', compact('user'));
}

/**
 * Actualiza los datos del usuario en la base de datos.
 */
public function updateUser(Request $request, User $user)
{
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
        'role' => ['required', 'string'],
        'status' => ['required', 'string'],
        'phone' => ['nullable', 'string', 'max:20'], // Teléfono para Bizum
    ]);

    $user->update([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'role' => $request->role,
        'status' => $request->status,
       
    ]);

    return redirect()->route('admin.dashboard')->with('status', 'Usuario actualizado correctamente.');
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
