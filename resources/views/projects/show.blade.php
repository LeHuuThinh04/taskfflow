<x-app-layout>
    <div class="h-full flex flex-col" x-data="{ activeTab: '{{ session('active_tab', 'board') }}' }">
        <div class="bg-white border-b border-gray-200 px-6 py-4">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 flex items-center">
                        {{ $project->ten_du_an }}
                        @if($isDemoMode ?? false)
                            <span class="ml-3 px-2 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">Demo Mode</span>
                        @endif
                    </h1>
                    <p class="text-gray-500 mt-1 text-sm">{{ $project->mo_ta }}</p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="flex -space-x-2 overflow-hidden">
                        @foreach($project->thanhVien as $member)
                            <img class="inline-block h-8 w-8 rounded-full ring-2 ring-white" 
                                 src="{{ $member->duong_dan_avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($member->ten) }}" 
                                 alt="{{ $member->ten }}"
                                 title="{{ $member->ten }}">
                        @endforeach
                        
                        @if(Auth::user()->la_admin)
                            <button onclick="document.getElementById('inviteMemberModal').classList.remove('hidden')" 
                                    class="inline-flex items-center justify-center h-8 w-8 rounded-full ring-2 ring-white bg-gray-100 text-gray-500 hover:bg-gray-200" 
                                    title="Mời thành viên">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex space-x-6 text-sm font-medium text-gray-500">
                <button @click="activeTab = 'board'" 
                        :class="{ 'text-indigo-600 border-b-2 border-indigo-600 pb-2': activeTab === 'board', 'hover:text-gray-700 pb-2': activeTab !== 'board' }">
                    Bảng công việc
                </button>
                <button @click="activeTab = 'activity'" 
                        :class="{ 'text-indigo-600 border-b-2 border-indigo-600 pb-2': activeTab === 'activity', 'hover:text-gray-700 pb-2': activeTab !== 'activity' }">
                    Hoạt động
                </button>
                <button @click="activeTab = 'settings'" 
                        :class="{ 'text-indigo-600 border-b-2 border-indigo-600 pb-2': activeTab === 'settings', 'hover:text-gray-700 pb-2': activeTab !== 'settings' }">
                    Cài đặt
                </button>
            </div>
        </div>

        <div x-show="activeTab === 'board'" class="flex-1 overflow-x-auto p-6">
            <div class="flex space-x-6 min-w-max h-full items-start">
                
                <div class="w-80 bg-gray-100 rounded-lg p-4 flex flex-col max-h-full">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="font-semibold text-gray-700">Cần làm</h3>
                        <span class="bg-gray-200 text-gray-600 text-xs px-2 py-1 rounded-full">{{ $tasksByStatus['Cần làm']->count() }}</span>
                    </div>
                    
                    <div class="space-y-3 overflow-y-auto pr-2 custom-scrollbar flex-1">
                        @foreach($tasksByStatus['Cần làm'] as $task)
                            @include('projects.partials.task-card', ['task' => $task])
                        @endforeach
                    </div>
                    
                    @if(Auth::user()->la_admin)
                        <button @click="$dispatch('open-modal', 'create-task-modal'); document.getElementById('task_status').value='Cần làm'" 
                                class="mt-3 w-full py-2 flex items-center justify-center text-gray-500 hover:bg-gray-200 rounded-md transition-colors text-sm">
                            <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Thêm thẻ
                        </button>
                    @endif
                </div>

                <div class="w-80 bg-gray-100 rounded-lg p-4 flex flex-col max-h-full">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="font-semibold text-gray-700">Đang làm</h3>
                        <span class="bg-gray-200 text-gray-600 text-xs px-2 py-1 rounded-full">{{ $tasksByStatus['Đang làm']->count() }}</span>
                    </div>
                    
                    <div class="space-y-3 overflow-y-auto pr-2 custom-scrollbar flex-1">
                        @foreach($tasksByStatus['Đang làm'] as $task)
                            @include('projects.partials.task-card', ['task' => $task])
                        @endforeach
                    </div>
                    
                    @if(Auth::user()->la_admin)
                        <button @click="$dispatch('open-modal', 'create-task-modal'); document.getElementById('task_status').value='Đang làm'" 
                                class="mt-3 w-full py-2 flex items-center justify-center text-gray-500 hover:bg-gray-200 rounded-md transition-colors text-sm">
                            <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Thêm thẻ
                        </button>
                    @endif
                </div>

                <div class="w-80 bg-gray-100 rounded-lg p-4 flex flex-col max-h-full">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="font-semibold text-gray-700">Hoàn thành</h3>
                        <span class="bg-green-200 text-green-700 text-xs px-2 py-1 rounded-full">{{ $tasksByStatus['Hoàn thành']->count() }}</span>
                    </div>
                    
                    <div class="space-y-3 overflow-y-auto pr-2 custom-scrollbar flex-1">
                        @foreach($tasksByStatus['Hoàn thành'] as $task)
                            @include('projects.partials.task-card', ['task' => $task])
                        @endforeach
                    </div>
                </div>

            </div>
        </div>

        <div x-show="activeTab === 'activity'" class="flex-1 p-6 overflow-y-auto max-w-4xl mx-auto w-full">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Nhật ký hoạt động</h3>
            <div class="flow-root">
                <ul role="list" class="-mb-8">
                    @foreach($activities as $activity)
                        <li>
                            <div class="relative pb-8">
                                @if(!$loop->last)
                                    <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                @endif
                                <div class="relative flex space-x-3">
                                    <div>
                                        <img class="h-8 w-8 rounded-full bg-gray-400 flex items-center justify-center ring-8 ring-white" 
                                             src="{{ $activity->nguoiDung->duong_dan_avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($activity->nguoiDung->ten) }}" 
                                             alt="">
                                    </div>
                                    <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                        <div>
                                            <p class="text-sm text-gray-500">
                                                <span class="font-medium text-gray-900">{{ $activity->nguoiDung->ten }}</span>
                                                {{ $activity->hanh_dong }}
                                                @if($activity->doiTuong)
                                                    <span class="font-medium text-gray-900">
                                                        {{ $activity->doiTuong->ten_cong_viec ?? $activity->doiTuong->ten_du_an ?? 'đối tượng' }}
                                                    </span>
                                                @endif
                                            </p>
                                        </div>
                                        <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                            <time datetime="{{ $activity->created_at }}">{{ $activity->created_at->diffForHumans() }}</time>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div x-show="activeTab === 'settings'" class="flex-1 p-6 max-w-2xl mx-auto w-full">
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Cài đặt dự án</h3>
                
                <div class="space-y-6">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Danh sách Nhãn (Tags)</h4>
                        <p class="text-sm text-gray-500 mb-3">Các nhãn được sử dụng trong dự án này.</p>
                        
                        <div class="flex flex-wrap gap-2 mb-4">
                            @foreach($allTags as $tag)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" 
                                      style="background-color: {{ $tag->mau_sac }}20; color: {{ $tag->mau_sac }}">
                                    {{ $tag->ten_nhan }}
                                    
                                    {{-- Chỉ Admin mới thấy nút Xóa (dấu x) --}}
                                    @if(Auth::user()->la_admin)
                                        <form action="{{ route('tags.destroy', $tag->id) }}" method="POST" class="ml-1 inline-block">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-gray-400 hover:text-gray-600 focus:outline-none" title="Xóa nhãn">×</button>
                                        </form>
                                    @endif
                                </span>
                            @endforeach
                        </div>

                        {{-- Chỉ Admin mới thấy Form Thêm nhãn --}}
                        @if(Auth::user()->la_admin)
                            <form action="{{ route('tags.store') }}" method="POST" class="flex gap-2">
                                @csrf
                                <input type="text" name="ten_nhan" placeholder="Tên nhãn mới" required
                                       class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                <input type="color" name="mau_sac" value="#6366f1" class="h-9 w-9 rounded border border-gray-300 p-1">
                                <button type="submit" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Thêm
                                </button>
                            </form>
                        @else
                            <p class="text-xs text-gray-400 italic">Chỉ quản trị viên mới có quyền thêm hoặc xóa nhãn.</p>
                        @endif
                    </div>

                    @if(Auth::user()->la_admin)
                        <div class="border-t border-gray-200 pt-6">
                            <h4 class="text-sm font-medium text-red-600">Khu vực nguy hiểm</h4>
                            <p class="text-sm text-gray-500 mb-3">Xóa dự án này và tất cả công việc liên quan. Hành động này không thể hoàn tác.</p>
                            
                            <form action="{{ route('projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa dự án này?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                    Xóa dự án
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div> {{-- Kết thúc div x-data chính --}}

    @if(Auth::user()->la_admin)
        <x-modal name="create-task-modal" :show="false">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Thêm công việc mới</h2>
                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id_du_an" value="{{ $project->id }}">
                    <input type="hidden" name="trang_thai" id="task_status" value="Cần làm">

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tên công việc</label>
                            <input type="text" name="ten_cong_viec" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Mô tả</label>
                            <textarea name="mo_ta" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Người thực hiện</label>
                            <select name="id_nguoi_thuc_hien" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="">-- Chưa gán --</option>
                                @foreach($project->thanhVien as $member)
                                    <option value="{{ $member->id }}">{{ $member->ten }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Hạn chót</label>
                            <input type="date" name="ngay_het_han" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">Hủy</button>
                        <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">Tạo công việc</button>
                    </div>
                </form>
            </div>
        </x-modal>
    @endif

    @if(Auth::user()->la_admin)
        <div id="inviteMemberModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Mời thành viên vào dự án</h3>
                        <button onclick="document.getElementById('inviteMemberModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-500">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    
                    <form action="{{ route('projects.add-member', $project->id) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Email thành viên</label>
                            <input type="email" name="member_email" required 
                                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-indigo-500"
                                   placeholder="nhap.email@example.com">
                            <p class="text-xs text-gray-500 mt-1">Người dùng phải có tài khoản trong hệ thống.</p>
                        </div>
                        
                        <div class="flex items-center justify-end space-x-3">
                            <button type="button" onclick="document.getElementById('inviteMemberModal').classList.add('hidden')"
                                    class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 font-medium">Hủy</button>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 font-medium">Gửi lời mời</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

</x-app-layout>