<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Requirement;
use App\Models\DesarrolloRequerimiento;

class AdminController extends Controller
{
    public function index()
    {
        // Estadísticas generales para el panel
        $totalUsers = User::count();
        $totalAuxiliares = User::whereIn('role', ['auxiliar_operativo', 'client', 'gestor_apoyo'])->count();
        $totalClients = $totalAuxiliares; // Mantenemos el nombre de variable por compatibilidad con la vista
        $totalDevelopers = User::where('role', 'developer')->count();
        $totalRequirements = Requirement::count();

        $pendingRequirements = Requirement::doesntHave('desarrollo')->count();
        $completedRequirements = DesarrolloRequerimiento::where('Estado', 'Finalizado')->count();

        // Últimos usuarios e historial reciente
        $recentUsers = User::latest()->take(5)->get();

        // Carga segura de relaciones (usa auxiliarOperativo si existe en el modelo, o user/client como respaldo)
        $relations = ['desarrollo'];
        $model = new Requirement();
        if (method_exists($model, 'auxiliarOperativo')) {
            $relations[] = 'auxiliarOperativo';
        } elseif (method_exists($model, 'user')) {
            $relations[] = 'user';
        } elseif (method_exists($model, 'client')) {
            $relations[] = 'client';
        }

        $recentRequirements = Requirement::with($relations)
            ->latest('FechaCreacion')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalAuxiliares',
            'totalClients',
            'totalDevelopers',
            'totalRequirements',
            'pendingRequirements',
            'completedRequirements',
            'recentUsers',
            'recentRequirements'
        ));
    }

    public function allRequirements(Request $request)
    {
        $relations = ['desarrollo.user'];
        $model = new Requirement();
        if (method_exists($model, 'auxiliarOperativo')) {
            $relations[] = 'auxiliarOperativo';
        } elseif (method_exists($model, 'user')) {
            $relations[] = 'user';
        } elseif (method_exists($model, 'client')) {
            $relations[] = 'client';
        }

        $query = Requirement::with($relations)->latest('FechaCreacion');

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('Descripcion', 'like', "%{$search}%")
                  ->orWhere('empresaDependencia', 'like', "%{$search}%")
                  ->orWhere('Prioridad', 'like', "%{$search}%");
            });
        }

        $requirements = $query->paginate(15)->withQueryString();

        return view('admin.requirements.index', compact('requirements'));
    }
}