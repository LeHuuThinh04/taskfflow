<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Việc của tôi</h1>

        @if($overdueTasks->count() > 0)
            <div class="mb-8">
                <h2 class="text-xl font-bold text-red-600 mb-4 flex items-center">
                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Trễ hạn ({{ $overdueTasks->count() }})
                </h2>
                <div class="space-y-3">
                    @foreach($overdueTasks as $task)
                        <div class="bg-white border-l-4 border-red-500 rounded-lg shadow p-4 hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <a href="{{ route('tasks.show', $task->id) }}" class="text-lg font-semibold text-gray-900 hover:text-indigo-600">
                                        {{ $task->ten_cong_viec }}
                                    </a>
                                    <a href="{{ route('projects.show', $task->id_du_an) }}" 
                                       class="block text-sm text-indigo-600 hover:text-indigo-800">
                                        {{ $task->duAn->ten_du_an }}
                                    </a>
                                    <p class="text-sm text-red-600 mt-1">
                                        Hạn: {{ $task->ngay_het_han->format('d/m/Y') }}
                                    </p>
                                </div>
                                <div class="flex flex-wrap gap-1">
                                    @foreach($task->nhan as $tag)
                                        <span class="px-2 py-1 text-xs rounded-full" 
                                              style="background-color: {{ $tag->mau_sac }}20; color: {{ $tag->mau_sac }};">
                                            {{ $tag->ten_nhan }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($todayTasks->count() > 0)
            <div class="mb-8">
                <h2 class="text-xl font-bold text-yellow-600 mb-4 flex items-center">
                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Hôm nay ({{ $todayTasks->count() }})
                </h2>
                <div class="space-y-3">
                    @foreach($todayTasks as $task)
                        <div class="bg-white border-l-4 border-yellow-500 rounded-lg shadow p-4 hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <a href="{{ route('tasks.show', $task->id) }}" class="text-lg font-semibold text-gray-900 hover:text-indigo-600">
                                        {{ $task->ten_cong_viec }}
                                    </a>
                                    <a href="{{ route('projects.show', $task->id_du_an) }}" 
                                       class="block text-sm text-indigo-600 hover:text-indigo-800">
                                        {{ $task->duAn->ten_du_an }}
                                    </a>
                                    <p class="text-sm text-yellow-600 mt-1">
                                        Hạn: Hôm nay
                                    </p>
                                </div>
                                <div class="flex flex-wrap gap-1">
                                    @foreach($task->nhan as $tag)
                                        <span class="px-2 py-1 text-xs rounded-full" 
                                              style="background-color: {{ $tag->mau_sac }}20; color: {{ $tag->mau_sac }};">
                                            {{ $tag->ten_nhan }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Sắp tới ({{ $upcomingTasks->count() }})
            </h2>
            <div class="space-y-3">
                @forelse($upcomingTasks as $task)
                    <div class="bg-white border-l-4 border-gray-300 rounded-lg shadow p-4 hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <a href="{{ route('tasks.show', $task->id) }}" class="text-lg font-semibold text-gray-900 hover:text-indigo-600">
                                    {{ $task->ten_cong_viec }}
                                </a>
                                <a href="{{ route('projects.show', $task->id_du_an) }}" 
                                   class="block text-sm text-indigo-600 hover:text-indigo-800">
                                    {{ $task->duAn->ten_du_an }}
                                </a>
                                @if($task->ngay_het_han)
                                    <p class="text-sm text-gray-600 mt-1">
                                        Hạn: {{ $task->ngay_het_han->format('d/m/Y') }}
                                    </p>
                                @endif
                            </div>
                            <div class="flex flex-wrap gap-1">
                                @foreach($task->nhan as $tag)
                                    <span class="px-2 py-1 text-xs rounded-full" 
                                          style="background-color: {{ $tag->mau_sac }}20; color: {{ $tag->mau_sac }};">
                                        {{ $tag->ten_nhan }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 bg-white rounded-lg">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Không có công việc nào</h3>
                        <p class="mt-1 text-sm text-gray-500">Bạn đã hoàn thành tất cả công việc!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>