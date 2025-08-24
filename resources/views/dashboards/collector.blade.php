<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tableau de Bord Collecteur') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <div class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">
                            {{ $stats['assigned_collections'] }}
                        </div>
                        <div class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                            Assignées
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                            {{ $stats['accepted_collections'] }}
                        </div>
                        <div class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                            Acceptées
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <div class="text-2xl font-bold text-orange-600 dark:text-orange-400">
                            {{ $stats['in_progress_collections'] }}
                        </div>
                        <div class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                            En Cours
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <div class="text-2xl font-bold text-green-600 dark:text-green-400">
                            {{ $stats['completed_collections'] }}
                        </div>
                        <div class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                            Terminées
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <div class="text-2xl font-bold text-purple-600 dark:text-purple-400">
                            {{ number_format($stats['total_quantity_collected'], 1) }}
                        </div>
                        <div class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                            kg Collectés
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                        Actions Rapides
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="{{ route('collections.index') }}" 
                           class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 text-center justify-center">
                            Mes Collections
                        </a>
                        <a href="{{ route('messages.index') }}" 
                           class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150 text-center justify-center">
                            Messages
                            @if($recent_messages->count() > 0)
                            <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                {{ $recent_messages->count() }}
                            </span>
                            @endif
                        </a>
                        <a href="{{ route('profile.edit') }}" 
                           class="inline-flex items-center px-4 py-2 bg-purple-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-700 focus:bg-purple-700 active:bg-purple-900 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition ease-in-out duration-150 text-center justify-center">
                            Profil
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Collections assignées -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                            Collections Assignées
                        </h3>
                        <div class="space-y-4">
                            @forelse($assigned_collections as $collection)
                            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ $collection->wasteReport->title }}
                                    </h4>
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                        @if($collection->status === 'assigned') bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-100
                                        @elseif($collection->status === 'accepted') bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-100
                                        @elseif($collection->status === 'in_progress') bg-orange-100 text-orange-800 dark:bg-orange-800 dark:text-orange-100
                                        @endif">
                                        @switch($collection->status)
                                            @case('assigned')
                                                Assignée
                                                @break
                                            @case('accepted')
                                                Acceptée
                                                @break
                                            @case('in_progress')
                                                En cours
                                                @break
                                        @endswitch
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                    <strong>Utilisateur:</strong> {{ $collection->wasteReport->user->name }}
                                </p>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                    <strong>Type:</strong> {{ $collection->wasteReport->waste_type }} - 
                                    <strong>Quantité:</strong> {{ $collection->wasteReport->quantity }} kg
                                </p>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">
                                    <strong>Adresse:</strong> {{ $collection->wasteReport->address }}
                                </p>
                                <div class="flex space-x-2">
                                    @if($collection->status === 'assigned')
                                    <button class="px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700">
                                        Accepter
                                    </button>
                                    @endif
                                    @if($collection->status === 'accepted')
                                    <button class="px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">
                                        Commencer
                                    </button>
                                    @endif
                                    @if($collection->status === 'in_progress')
                                    <button class="px-3 py-1 bg-purple-600 text-white text-xs rounded hover:bg-purple-700">
                                        Terminer
                                    </button>
                                    @endif
                                    <button class="px-3 py-1 bg-gray-600 text-white text-xs rounded hover:bg-gray-700">
                                        Navigation
                                    </button>
                                </div>
                            </div>
                            @empty
                            <p class="text-center text-gray-500 dark:text-gray-400 py-8">
                                Aucune collection assignée pour le moment
                            </p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Messages récents -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                            Messages Non Lus
                        </h3>
                        <div class="space-y-4">
                            @forelse($recent_messages as $message)
                            <div class="border-l-4 border-blue-500 bg-blue-50 dark:bg-blue-900/20 p-4 rounded">
                                <div class="flex justify-between items-start mb-2">
                                    <p class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ $message->sender->name }}
                                    </p>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $message->created_at->diffForHumans() }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-700 dark:text-gray-300">
                                    {{ Str::limit($message->content, 100) }}
                                </p>
                                <div class="mt-2">
                                    <a href="{{ route('messages.show', $message) }}" 
                                       class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-xs">
                                        Lire le message complet
                                    </a>
                                </div>
                            </div>
                            @empty
                            <p class="text-center text-gray-500 dark:text-gray-400 py-8">
                                Aucun nouveau message
                            </p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
