<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DextakUsers;

class DextakUsersController extends Controller
{
    public function index(Request $request){
        $search = $request->query('search');
        $query = DextakUsers::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nome', 'like', "%{$search}%")
                    ->orWhere('cep', 'like', "%{$search}%")
                    ->orWhere('cidade', 'like', "%{$search}%")
                    ->orWhere('estado', 'like', "%{$search}%")
                    ->orWhere('rua', 'like', "%{$search}%")
                    ->orWhere('bairro', 'like', "%{$search}%");
            });
        }

        $dextakUserInfo = $query->get();
        return view('index',compact('dextakUserInfo'));
    }
    public function create(){
        return view('create');
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:100',
            'data_nascimento' => 'required|date',
            'cep' => 'required|string|max:9',
            'rua' => 'required|string|max:255',
            'endereco' => 'required|string|max:255',
            'bairro' => 'required|string|max:100',
            'cidade' => 'required|string|max:100',
            'estado' => 'required|string|max:2',
        ]);

        DextakUsers::create($data);

        return redirect('/');
    }
    public function destroy($id){
        DextakUsers::findOrFail($id)->delete();
        return redirect('/');
    }
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:100',
            'data_nascimento' => 'required|date',
            'cep' => 'required|string|max:9',
            'rua' => 'required|string|max:255',
            'endereco' => 'required|string|max:255',
            'bairro' => 'required|string|max:100',
            'cidade' => 'required|string|max:100',
            'estado' => 'required|string|max:2',
        ]);

        $endereco = DextakUsers::findOrFail($id);
        $endereco->update($data);

        return redirect('/');
    }
}
