<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Mon Tableau de Bord') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                            {{ $stats['total_reports'] }}
                        </div>
                        <div class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                            Total Signalements
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <div class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">
                            {{ $stats['pending_reports'] }}
                        </div>
                        <div class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                            En Attente
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <div class="text-2xl font-bold text-orange-600 dark:text-orange-400">
                            {{ $stats['assigned_reports'] }}
                        </div>
                        <div class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                            Assignés
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <div class="text-2xl font-bold text-green-600 dark:text-green-400">
                            {{ $stats['collected_reports'] }}
                        </div>
                        <div class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                            Collectés
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <div class="text-2xl font-bold text-purple-600 dark:text-purple-400">
                            {{ number_format($stats['total_quantity_reported'], 1) }}
                        </div>
                        <div class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                            kg Signalés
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
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <a href="{{ route('waste-reports.create') }}" 
                           class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 text-center justify-center">
                            Nouveau Signalement
                        </a>
                        <a href="{{ route('waste-reports.index') }}" 
                           class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150 text-center justify-center">
                            Mes Signalements
                        </a>
                        <a href="{{ route('messages.index') }}" 
                           class="inline-flex items-center px-4 py-2 bg-purple-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-700 focus:bg-purple-700 active:bg-purple-900 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition ease-in-out duration-150 text-center justify-center">
                            Messages
                            @if($recent_messages->count() > 0)
                            <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                {{ $recent_messages->count() }}
                            </span>
                            @endif
                        </a>
                        <a href="{{ route('profile.edit') }}" 
                           class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 text-center justify-center">
                            Mon Profil
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Signalements récents -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                            Mes Signalements Récents
                        </h3>
                        <div class="space-y-4">
                            @forelse($recent_reports as $report)
                            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ $report->title }}
                                    </h4>
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                        @if($report->status === 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-100
                                        @elseif($report->status === 'assigned') bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-100
                                        @elseif($report->status === 'collected') bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100
                                        @else bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-100
                                        @endif">
                                        @switch($report->status)
                                            @case('pending')
                                                En attente
                                                @break
                                            @case('assigned')
                                                Assigné
                                                @break
                                            @case('collected')
                                                Collecté
                                                @break
                                            @default
                                                {{ $report->status }}
                                        @endswitch
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                    <strong>Type:</strong> {{ $report->waste_type }} - 
                                    <strong>Quantité:</strong> {{ $report->quantity }} kg
                                </p>
                                @if($report->collection && $report->collection->collector)
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                    <strong>Collecteur assigné:</strong> {{ $report->collection->collector->name }}
                                </p>
                                @endif
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Signalé le {{ $report->created_at->format('d/m/Y à H:i') }}
                                </p>
                                <div class="mt-3 flex space-x-2">
                                    <a href="{{ route('waste-reports.show', $report) }}" 
                                       class="px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">
                                        Voir détails
                                    </a>
                                    @if($report->status === 'pending')
                                    <a href="{{ route('waste-reports.edit', $report) }}" 
                                       class="px-3 py-1 bg-yellow-600 text-white text-xs rounded hover:bg-yellow-700">
                                        Modifier
                                    </a>
                                    @endif
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-8">
                                <div class="text-gray-500 dark:text-gray-400 mb-4">
                                    Aucun signalement pour le moment
                                </div>
                                <a href="{{ route('waste-reports.create') }}" 
                                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Créer mon premier signalement
                                </a>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Messages récents et conseils -->
                <div class="space-y-6">
                    <!-- Messages récents -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                                Messages Non Lus
                            </h3>
                            <div class="space-y-4">
                                @forelse($recent_messages as $message)
                                <div class="border-l-4 border-green-500 bg-green-50 dark:bg-green-900/20 p-4 rounded">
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
                                           class="text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300 text-xs">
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

                    <!-- Conseils -->
                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-white">
                            <h3 class="text-lg font-semibold mb-4">
                                💡 Conseils pour bien signaler
                            </h3>
                            <ul class="space-y-2 text-sm">
                                <li>• Prenez une photo claire des déchets</li>
                                <li>• Estimez le poids au mieux</li>
                                <li>• Précisez l'adresse exacte</li>
                                <li>• Activez la géolocalisation</li>
                                <li>• Triez les déchets si possible</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
