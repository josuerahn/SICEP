<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\SocialProfile;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        $cursos = Course::all();
        return view('auth.register', compact('cursos'));
    }

    public function register(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email',
                'password' => ['required', 'string', 'confirmed', 'min:6'],
                'whatsapp' => 'required|string|unique:users,whatsapp',
                'dni' => 'required|string|unique:users,dni',
                'fecha_nacimiento' => 'required|date',
                'course_id' => 'required|exists:courses,id',
                'profile_photo' => 'required|image|max:5048',
            ], [
                'name.required' => 'El nombre es obligatorio.',
                'email.required' => 'El correo electrónico es obligatorio.',
                'email.email' => 'El correo electrónico debe ser válido.',
                'email.unique' => 'Este correo ya existe.',
                'password.required' => 'La contraseña es obligatoria.',
                'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
                'password.confirmed' => 'Las contraseñas no coinciden.',
                'whatsapp.required' => 'El número de WhatsApp es obligatorio.',
                'whatsapp.unique' => 'Este número de WhatsApp ya existe.',
                'dni.required' => 'El DNI es obligatorio.',
                'dni.unique' => 'Este DNI ya existe.',
                'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
                'fecha_nacimiento.date' => 'La fecha de nacimiento debe ser válida.',
                'course_id.required' => 'Debes seleccionar un curso.',
                'course_id.exists' => 'El curso seleccionado no es válido.',
                'profile_photo.required' => 'La foto de perfil es obligatoria.',
                'profile_photo.image' => 'El archivo debe ser una imagen.',
                'profile_photo.max' => 'La imagen no debe pesar más de 5MB.',
            ]);

            DB::beginTransaction();

            try {
                // Asegurar que existe el directorio para las fotos
                if (!Storage::exists('public/profile_photos')) {
                    Storage::makeDirectory('public/profile_photos');
                }

                // Crear enlace simbólico si no existe
                if (!file_exists(public_path('storage'))) {
                    try {
                        app('command.storage.link')->handle();
                    } catch (\Exception $e) {
                        Log::error('Error al crear enlace simbólico: ' . $e->getMessage());
                    }
                }

                $photoPath = null;
                if ($request->hasFile('profile_photo')) {
                    $photoPath = $request->file('profile_photo')->store('profile_photos', 'public');
                    $photoPath = str_replace('public/', '', $photoPath);
                }

                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'profile_photos' => $photoPath,
                    'whatsapp' => $validated['whatsapp'],
                    'dni' => $validated['dni'],
                    'fecha_nacimiento' => $validated['fecha_nacimiento'],
                    'course_id' => $validated['course_id'],
                    'role_id' => 3, // Rol de estudiante
                ]);

                if ($user) {
                    SocialProfile::create([
                        'user_id' => $user->id,
                        'linkedin' => $request->linkedin,
                        'github' => $request->github,
                        'gitlab' => $request->gitlab,
                        'wordpress' => $request->wordpress,
                        'notion' => $request->notion,
                    ]);

                    DB::commit();
                    return redirect()->route('login')
                        ->with('success', 'Registro exitoso. Por favor, inicia sesión.');
                }

                throw new \Exception('No se pudo crear el usuario.');

            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Error en registro: ' . $e->getMessage());
                return back()
                    ->withErrors(['error' => 'Error en el registro. Por favor, intenta nuevamente.'])
                    ->withInput();
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            Log::error('Error inesperado en registro: ' . $e->getMessage());
            return back()
                ->withErrors(['error' => 'Error inesperado. Por favor, intenta nuevamente.'])
                ->withInput();
        }
    }
}
