<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request; // ✅ IMPORT CORRETO

class UserController extends Controller
{
    /**
     * Listar usuários com paginação e pesquisa
     */



public function search(Request $request)
{
    $query = $request->get('query', '');

    $users = User::where('name', 'like', "%{$query}%")
                 ->orWhere('email', 'like', "%{$query}%")
                 ->orderByDesc('id')
                 ->take(10)
                 ->get();

    // Retorna JSON com link direto para visualização
    $results = $users->map(function($user) use ($query) {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'link' => route('user.show', $user->id),
        ];
    });

    return response()->json($results);
}


   public function index(Request $request)
{
    $query = User::query();

    // Filtro por nome ou e-mail
    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    // Paginação
    $users = $query->orderByDesc('id')->paginate(7);
    $users->appends($request->all()); // mantém a busca nos links de paginação

    return view('users.index', compact('users'));
}




    /**
     * Exibir formulário para criar usuário
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Salvar usuário no banco
     */
    public function store(UserRequest $request)
    {
        $data = $request->validated();

       

        // Hash da senha
        $data['password'] = bcrypt($data['password']);

        User::create($data);

        return redirect()->route('user.index')
            ->with('success', 'Usuário cadastrado com sucesso!');
    }

    /**
     * Visualizar detalhes do usuário
     */
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    /**
     * Formulário para editar usuário
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Atualizar usuário
     */
    public function update(UserRequest $request, User $user)
    {
        $data = $request->validated();

       

        // Atualizar senha apenas se informada
        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']); // Mantém a senha antiga
        }

        $user->update($data);

        return redirect()->route('user.show', $user->id)
            ->with('success', 'Usuário atualizado com sucesso!');
    }

    /**
     * Apagar usuário
     */
    public function destroy(User $user)
    {
       
        $user->delete();

        return redirect()->route('user.index')
            ->with('success', 'Usuário apagado com sucesso!');
    }
}
