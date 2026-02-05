@extends('layouts.app')

@section('title', 'Gestão de Salões')

@section('content')
<div class="saloes-header">
    <h2>Gestão de Salões</h2>
    <button class="btn-primary" id="btn-novo-salao">
        <span class="material-icons-sharp">add</span>
        Adicionar Salão
    </button>
</div>

<div class="recent-orders">
    <table class="tabela-fixa">
        <thead>
            <tr>
                <th>Nome do Salão</th>
                <th>Endereço</th>
                <th>Telefone</th>
                <th>Email</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            
        <tr>
                <td>Salão 1</td>
                <td>Rua 100, Bairro Marginal</td>
                <td>(84) 910000-000</td>
                <td>salao1@email.com</td>
                <td>
                    <button class="btn-editar"><span class="material-icons-sharp">edit</span></button>
                    <button class="btn-excluir"><span class="material-icons-sharp">delete</span></button>
                </td>
            </tr>
            <tr>
                <td>Salão 2</td>
                <td>Rua 101, Bairro Marginal</td>
                <td>(84) 910010-001</td>
                <td>salao2@email.com</td>
                <td>
                    <button class="btn-editar"><span class="material-icons-sharp">edit</span></button>
                    <button class="btn-excluir"><span class="material-icons-sharp">delete</span></button>
                </td>
            </tr>
            <tr>
                <td>Salão 3</td>
                <td>Rua 102, Bairro Marginal</td>
                <td>(84) 910020-002</td>
                <td><span class="status-badge manutencao">MANUTENÇÃO</span></td>
                <td>
                    <button class="btn-editar"><span class="material-icons-sharp">edit</span></button>
                    <button class="btn-excluir"><span class="material-icons-sharp">delete</span></button>
                </td>
            </tr>
            <!-- Adicione mais linhas conforme necessário -->
        </tbody>
    </table>
</div>

<!-- Modal para adicionar/editar salão -->
<div class="modal" id="modal-salao">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modal-titulo">Novo Salão</h2>
            <button class="close-modal">
                <span class="material-icons-sharp">close</span>
            </button>
        </div>
        <form id="form-salao" class="formulario-salao">
            <input type="hidden" id="salao-id">
            <div class="form-group">
                <label for="nome">Nome do Salão</label>
                <input type="text" id="nome" name="nome" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="endereco">Endereço</label>
                <input type="text" id="endereco" name="endereco" required>
            </div>

            <div class="form-group">
                <label for="cidade">Cidade</label>
                <input type="text" id="cidade" name="cidade" required>
            </div>

            <div class="form-group">
                <label for="telefone">Telefone</label>
                <input type="text" id="telefone" name="telefone" required>
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" rows="4" required></textarea>
            </div>

            <input type="hidden" id="latitude" name="latitude">
            <input type="hidden" id="longitude" name="longitude">


            <!-- Seção de Fotos -->
            <div class="form-group" style="grid-column: 1 / -1;">
                <label>Fotos do Salão</label>
                <div class="upload-area" id="upload-area">
                    <div class="upload-prompt">
                        <span class="material-icons-sharp">cloud_upload</span>
                        <p>Arraste e solte fotos aqui ou</p>
                        <label for="fotos" class="btn-secondary">Selecionar Fotos</label>
                        <input type="file" id="fotos" name="fotos" multiple accept="image/*" style="display: none;">
                    </div>
                    <div class="preview-container" id="preview-container">
                        <!-- Preview das imagens será adicionado aqui via JavaScript -->
                    </div>
                </div>
            </div>

            <div class="form-actions" style="grid-column: 1 / -1;">
                <button type="submit" class="btn-primary">
                    <span class="material-icons-sharp">save</span>
                    Salvar
                </button>
                <button type="button" class="btn-secondary" onclick="fecharModal()">
                    <span class="material-icons-sharp">close</span>
                    Cancelar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
@vite(['resources/css/saloes.css'])
@endpush

@push('scripts')
@vite(['resources/js/saloes.js'])
@endpush