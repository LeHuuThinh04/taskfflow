<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
            <p class="mt-1 text-sm text-gray-600">Chào mừng trở lại, {{ $user->ten }}!</p> 
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white overflow-hidden shadow rounded-lg p-5">
                <p class="text-sm font-medium text-gray-500 truncate">Tổng công việc đang hoạt động</p>
                <div class="mt-1 text-3xl font-semibold text-gray-900">{{ $totalActiveTasks }}</div>
            </div>
            <div class="bg-white overflow-hidden shadow rounded-lg p-5">
                <p class="text-sm font-medium text-red-600 truncate">Công việc trễ hạn</p>
                <div class="mt-1 text-3xl font-semibold text-red-600">{{ $overdueTasks }}</div>
            </div>
            <div class="bg-white overflow-hidden shadow rounded-lg p-5">
                <p class="text-sm font-medium text-gray-500 truncate">Sắp hết hạn (7 ngày tới)</p>
                <div class="mt-1 text-3xl font-semibold text-gray-900">{{ $upcomingTasks }}</div>
            </div>
        </div>

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-900">Dự án của tôi</h2>
            
            @can('create-project')
                <button onclick="document.getElementById('createProjectModal').classList.remove('hidden')" 
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                    + Tạo dự án mới
                </button>
            @endcan
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($projects as $project)
                <div class="bg-white shadow overflow-hidden rounded-lg hover:shadow-lg transition-shadow">
                    <a href="{{ route('projects.show', $project->id) }}" class="block p-5">
                        <h3 class="text-lg font-semibold text-gray-900 truncate">{{ $project->ten_du_an }}</h3>
                        <p class="mt-1 text-sm text-gray-500 line-clamp-2">{{ $project->mo_ta }}</p>

                        <div class="mt-4 flex items-center justify-between text-sm text-gray-600">
                            <span>Thành viên: {{ $project->so_thanh_vien }}</span>
                            <span>Tiến độ: {{ $project->tien_do }}%</span>
                        </div>
                        
                        <div class="mt-2 bg-gray-200 rounded-full h-2.5">
                            <div class="bg-indigo-600 h-2.5 rounded-full" style="width: {{ $project->tien_do }}%"></div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-span-full text-center py-12 bg-white rounded-lg shadow-md">
                    <p class="text-gray-500">Bạn chưa tham gia hoặc tạo dự án nào.</p>
                </div>
            @endforelse
        </div>

    </div> 
    
    @can('create-project')
        <div id="createProjectModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 text-center mb-4">Tạo dự án mới</h3>
                    
                    <form action="{{ route('projects.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="ten_du_an">
                                Tên dự án <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="ten_du_an" id="ten_du_an" required
                                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500" 
                                   placeholder="Ví dụ: Website bán hàng">
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="mo_ta">
                                Mô tả
                            </label>
                            <textarea name="mo_ta" id="mo_ta" rows="3"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500"
                                    placeholder="Mô tả ngắn về dự án..."></textarea>
                        </div>

                        <div class="flex items-center justify-end space-x-3">
                            <button type="button" 
                                    onclick="document.getElementById('createProjectModal').classList.add('hidden')"
                                    class="px-4 py-2 bg-gray-200 text-gray-800 text-base font-medium rounded-md shadow-sm hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300">
                                Hủy
                            </button>
                            
                            <button type="submit" 
                                    class="px-4 py-2 bg-indigo-600 text-white text-base font-medium rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                Tạo dự án
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endcan 
</x-app-layout>