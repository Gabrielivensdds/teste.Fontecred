@extends('layouts.app')

@section('title', 'Usuários')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Usuários</h1>
    <div class="flex gap-2">
        <div x-data="{ open: false }">
            <button @click="open = true" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors text-sm">
                Importar CSV
            </button>

            <!-- Modal Import CSV -->
            <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
                <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md" @click.away="open = false">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Importar Usuários via CSV</h3>
                    <form method="POST" action="{{ route('users.import') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Arquivo CSV</label>
                            <input type="file" name="csv_file" accept=".csv,.txt" required
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            <p class="mt-1 text-xs text-gray-500">Colunas esperadas: name, email, password, expiration_date</p>
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" @click="open = false" class="px-4 py-2 text-sm text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">Cancelar</button>
                            <button type="submit" class="px-4 py-2 text-sm text-white bg-green-600 rounded-md hover:bg-green-700">Importar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <a href="{{ route('users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors text-sm">
            Novo Usuário
        </a>
    </div>
</div>

<!-- Search -->
<form method="GET" action="{{ route('users.index') }}" class="mb-6">
    <div class="flex gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nome ou email..."
            class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
        <button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition-colors text-sm">Buscar</button>
        @if($search)
            <a href="{{ route('users.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 transition-colors text-sm">Limpar</a>
        @endif
    </div>
</form>

<!-- Table -->
@if($users->count() > 0)
<div class="bg-white shadow-sm rounded-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nome</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expiração</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Admin</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($users as $user)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->name }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->email }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    @if($user->access_expires_at)
                        <span class="{{ $user->isExpired() ? 'text-red-600' : 'text-gray-500' }}">
                            {{ $user->access_expires_at->format('d/m/Y') }}
                        </span>
                    @else
                        <span class="text-red-600">Não definida</span>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    @if($user->is_admin)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Admin</span>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm" x-data="{ confirmDelete: false }">
                    <a href="{{ route('users.edit', $user) }}" class="text-blue-600 hover:text-blue-800 mr-3">Editar</a>

                    @if($user->id !== auth()->id())
                        <button @click="confirmDelete = true" class="text-red-600 hover:text-red-800">Deletar</button>

                        <!-- Modal Delete -->
                        <div x-show="confirmDelete" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
                            <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-sm" @click.away="confirmDelete = false">
                                <h3 class="text-lg font-semibold text-gray-800 mb-2">Confirmar exclusão</h3>
                                <p class="text-gray-600 mb-4">Tem certeza que deseja remover <strong>{{ $user->name }}</strong>?</p>
                                <div class="flex justify-end gap-2">
                                    <button @click="confirmDelete = false" class="px-4 py-2 text-sm text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">Cancelar</button>
                                    <form method="POST" action="{{ route('users.destroy', $user) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-4 py-2 text-sm text-white bg-red-600 rounded-md hover:bg-red-700">Confirmar</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <span class="text-gray-400 cursor-not-allowed">Deletar</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $users->links() }}
</div>
@else
<div class="bg-white shadow-sm rounded-lg p-8 text-center">
    <p class="text-gray-500">{{ $search ? 'Nenhum usuário encontrado.' : 'Nenhum usuário cadastrado.' }}</p>
</div>
@endif
@endsection
