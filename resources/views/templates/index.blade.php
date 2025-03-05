<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <!-- Campo de pesquisa -->
        <div class="pb-4 bg-white dark:bg-gray-900">
            <label for="table-search" class="sr-only">Pesquisar templates...</label>
            <div class="relative mt-1">
                <div class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                    </svg>
                </div>
                <input type="text" id="table-search" class="block pt-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Pesquisar templates...">
            </div>
        </div>
{{--        <a href="{{ route('templates.create') }}" class="btn btn-primary">Novo Template</a>--}}
        <!-- Tabela de templates -->
        <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
            <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">
                                ID
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Título
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Criado em
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Ações
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($templates as $template)
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <th class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                {{ $template->id }}
                            </th>
                            <td class="px-6 py-4">
                                {{ $template->title }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $template->created_at->format('d/m/Y') }}
                            </td>
                            <td class="flex items-center px-6 py-4">
                                <a href="{{ route('templates.show', $template->id) }}"
                                   class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Visualizar</a>
                                <a href="{{ route('templates.edit', $template->id) }}"
                                   class="font-medium text-green-900 dark:text-green-400 hover:underline ms-3">Editar</a>
                                <form action="{{ route('templates.destroy', $template->id) }}" method="POST" x-data>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            @click.prevent="if(confirm('Deseja realmente eliminar este template?')) { $el.closest('form').submit() }"
                                            class="text-red-600 hover:underline ms-3">Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

