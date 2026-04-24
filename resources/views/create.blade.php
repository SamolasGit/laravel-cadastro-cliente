<x-layout>

    <h1>Novo Endereço</h1>

    <form action="/enderecos" method="POST" class="form">
        @csrf
        <div class="form-grid">
            <div class="form-group full-width">
                <label>Nome Completo</label>
                <input type="text" name="nome" placeholder="Ex: João Silva" maxlength="32" required>
            </div>

            <div class="form-group">
                <label>Data de Nascimento</label>
                <input type="date" name="data_nascimento">
            </div>

            <div class="form-group">
                <label>CEP</label>
                <input type="text" id="cep" name="cep" placeholder="00000-000" maxlength="9">
            </div>

            <div class="form-group">
                <label>Cidade</label>
                <input type="text" id="cidade" name="cidade">
            </div>

            <div class="form-group">
                <label>Estado</label>
                <input type="text" id="estado" name="estado">
            </div>

            <div class="form-group full-width">
                <label>Endereço</label>
                <input type="text" id="endereco" name="endereco">
            </div>

            <div class="form-group">
                <label>Bairro</label>
                <input type="text" id="bairro" name="bairro">
            </div>

            <div class="form-group">
                <label>Rua</label>
                <input type="text" id="rua" name="rua">
            </div>
        </div>

        <div class="footer-actions">
            <button type="submit" style="width: 200px;">Salvar Cadastro</button>
        </div>
    </form>

    <script src="/js/autoCompleteCEP.js"></script>
</x-layout>
