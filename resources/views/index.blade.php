<x-layout>

<div class="table-header-flex">
    <h1>Endereços Cadastrados</h1>

    <div class="header-actions">
        <form method="GET" action="/" class="search-form">
            <input type="search" name="search" placeholder="Buscar..." value="{{ request('search') }}">
            <button type="submit" class="btn-search">Buscar</button>
        </form>

        <a href="/create" class="btn-add">Novo Usuário</a>
    </div>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Nascimento</th>
                <th>CEP</th>
                <th>Cidade/UF</th>
                <th>Logradouro</th>
                <th>Bairro</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($dextakUserInfo as $dui)

            <tr>
                <td>
                    <input name="nome" form="update-form-{{ $dui->id }}" value="{{ $dui->nome }}">
                </td>

                <td>
                    <input type="date" name="data_nascimento" form="update-form-{{ $dui->id }}" value="{{ $dui->data_nascimento }}">
                </td>

                <td>
                    <input name="cep" form="update-form-{{ $dui->id }}" value="{{ $dui->cep }}" style="width: 90px;">
                </td>

                <td>
                    <div style="display:flex; gap:4px;">
                        <input name="cidade" form="update-form-{{ $dui->id }}" value="{{ $dui->cidade }}">
                        <input name="estado" form="update-form-{{ $dui->id }}" value="{{ $dui->estado }}" style="width:35px; text-align:center;">
                    </div>
                </td>

                <td>
                    <input name="rua" form="update-form-{{ $dui->id }}" value="{{ $dui->rua }}">
                </td>

                <td>
                    <input name="bairro" form="update-form-{{ $dui->id }}" value="{{ $dui->bairro }}">
                </td>

                <td class="actions-cell">
                    <form id="update-form-{{ $dui->id }}" action="/enderecos/{{ $dui->id }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="endereco" value="{{ $dui->endereco }}">
                    </form>
                    <button type="submit" form="update-form-{{ $dui->id }}" class="btn-save">Salvar</button>

                    <form action="/enderecos/{{ $dui->id }}" method="POST" onsubmit="return confirm('Excluir este registro?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete">Excluir</button>
                    </form>
                </td>
            </tr>

            @endforeach
        </tbody>
    </table>
</div>

</x-layout>
