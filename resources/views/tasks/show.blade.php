<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-lg" 
            x-data="{ activeTab: '{{ session('active_tab', 'details') }}' }">
            <!-- Header -->
            <div class="border-b border-gray-200 p-6">
                <div class="flex justify-between items-start mb-4">
                    <h2 class="text-2xl font-bold text-gray-900">{{ $task->ten_cong_viec }}</h2>
                    <a href="{{ route('projects.show', $task->id_du_an) }}" 
                       class="text-gray-400 hover:text-gray-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </a>
                </div>
                <a href="{{ route('projects.show', $task->id_du_an) }}" 
                   class="text-sm text-indigo-600 hover:text-indigo-800">
                    {{ $task->duAn->ten_du_an }}
                </a>
            </div>

            <!-- Tabs -->
            <div class="border-b border-gray-200 px-6">
                <nav class="-mb-px flex space-x-8">
                    <button @click="activeTab = 'details'" 
                            :class="activeTab === 'details' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500'"
                            class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Chi tiết
                    </button>
                    <button @click="activeTab = 'chat'" 
                            :class="activeTab === 'chat' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500'"
                            class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Thảo luận ({{ $task->tinNhan->count() }})
                    </button>
                </nav>
            </div>

            <!-- Tab: Details -->
            <div x-show="activeTab === 'details'" class="p-6">
                <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tên công việc</label>
                        <input type="text" name="ten_cong_viec" value="{{ $task->ten_cong_viec }}" @disabled(!Auth::user()->la_admin) required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Mô tả</label>
                        <textarea name="mo_ta" rows="4" @disabled(!Auth::user()->la_admin)
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ $task->mo_ta }}</textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Trạng thái</label>
                            <select name="trang_thai" @disabled(!Auth::user()->la_admin)
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="Cần làm" {{ $task->trang_thai === 'Cần làm' ? 'selected' : '' }}>Cần làm</option>
                                <option value="Đang làm" {{ $task->trang_thai === 'Đang làm' ? 'selected' : '' }}>Đang làm</option>
                                <option value="Hoàn thành" {{ $task->trang_thai === 'Hoàn thành' ? 'selected' : '' }}>Hoàn thành</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Gán cho</label>
                            <select name="id_nguoi_thuc_hien" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" @disabled(!Auth::user()->la_admin)>
                                <option value="">-- Chưa gán --</option>
                                @foreach($task->duAn->thanhVien as $member)
                                    <option value="{{ $member->id }}" {{ $task->id_nguoi_thuc_hien === $member->id ? 'selected' : '' }}>
                                        {{ $member->ten }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Hạn chót</label>
                        <input type="date" name="ngay_het_han" 
                               value="{{ $task->ngay_het_han?->format('Y-m-d') }}" @disabled(!Auth::user()->la_admin)
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nhãn</label>
                        
                        @if(Auth::user()->la_admin)
                            {{-- --- GIAO DIỆN ADMIN: Hiển thị Checkbox để chỉnh sửa --- --}}
                            <div class="flex flex-wrap gap-2 p-3 border border-gray-300 rounded-lg bg-gray-50">
                                @php
                                    $allTags = \App\Models\Nhan::all();
                                @endphp
                                
                                @foreach($allTags as $tag)
                                    <label class="inline-flex items-center cursor-pointer hover:bg-gray-100 p-1 rounded transition-colors">
                                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}" 
                                               {{ $task->nhan->contains($tag->id) ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                                        <span class="ml-2 px-2 py-1 text-xs rounded font-medium select-none" 
                                              style="background-color: {{ $tag->mau_sac }}20; color: {{ $tag->mau_sac }}; border: 1px solid {{ $tag->mau_sac }}40;">
                                            {{ $tag->ten_nhan }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        @else
                            {{-- --- GIAO DIỆN USER: Chỉ hiển thị nhãn đã gán (Read-only) --- --}}
                            <div class="flex flex-wrap gap-2 p-3 border border-gray-200 rounded-lg bg-gray-50 min-h-[46px]">
                                @if($task->nhan->count() > 0)
                                    @foreach($task->nhan as $tag)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium" 
                                              style="background-color: {{ $tag->mau_sac }}20; color: {{ $tag->mau_sac }}; border: 1px solid {{ $tag->mau_sac }}40;">
                                            {{ $tag->ten_nhan }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-sm text-gray-500 italic flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                        Chưa có nhãn nào.
                                    </span>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                        @if(Auth::user()->la_admin)
                            <button type="button" 
                                    onclick="if(confirm('Xóa công việc này?')) { document.getElementById('deleteTaskForm').submit(); }"
                                    class="px-4 py-2 text-sm font-medium text-red-600 bg-white border border-red-300 rounded-lg hover:bg-red-50">
                                Xóa công việc
                            </button>
                            
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">
                                Lưu thay đổi
                            </button>
                        @else
                            <span class="text-sm text-gray-500 italic">Chỉ Quản trị viên mới có quyền chỉnh sửa.</span>
                        @endif
                    </div>
                </form>

                @can('delete', $task)
                    <form id="deleteTaskForm" action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                @endcan

                <!-- File Attachments -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Tệp đính kèm</h3>
                    
                    <form action="{{ route('files.store') }}" method="POST" enctype="multipart/form-data" class="mb-4">
                        @csrf
                        <input type="hidden" name="tep_dinh_kem_cho_type" value="App\Models\CongViec">
                        <input type="hidden" name="tep_dinh_kem_cho_id" value="{{ $task->id }}">
                        
                        <div class="flex space-x-2">
                            <input type="file" name="file" required
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                Tải lên
                            </button>
                        </div>
                    </form>

                    <div class="space-y-2">
                        @forelse($task->tepDinhKem as $file)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                    </svg>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $file->ten_goc }}</p>
                                        <p class="text-xs text-gray-500">Tải lên bởi {{ $file->nguoiTaiLen->ten }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('files.download', $file->id) }}" 
                                       class="text-indigo-600 hover:text-indigo-800">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                    </a>
                                    @if($file->id_nguoi_tai_len === Auth::id())
                                        <form action="{{ route('files.destroy', $file->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-center py-4">Chưa có tệp đính kèm nào</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Tab: Chat -->
            <div x-show="activeTab === 'chat'" class="p-6">
                <div class="space-y-4 mb-6 max-h-96 overflow-y-auto">
                    @forelse($task->tinNhan as $message)
                        <div class="flex {{ $message->id_nguoi_gui === Auth::id() ? 'justify-end' : 'justify-start' }}">
                            <div class="flex items-start space-x-2 max-w-md {{ $message->id_nguoi_gui === Auth::id() ? 'flex-row-reverse space-x-reverse' : '' }}">
                                <img src="{{ $message->nguoiGui->duong_dan_avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($message->nguoiGui->ten) }}" 
                                     alt="{{ $message->nguoiGui->ten }}"
                                     class="w-8 h-8 rounded-full">
                                <div>
                                    <div class="px-4 py-2 rounded-lg {{ $message->id_nguoi_gui === Auth::id() ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-900' }}">
                                        <p class="text-sm">{{ $message->noi_dung }}</p>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1 {{ $message->id_nguoi_gui === Auth::id() ? 'text-right' : '' }}">
                                        {{ $message->nguoiGui->ten }} • {{ $message->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">Chưa có tin nhắn nào. Hãy bắt đầu cuộc trò chuyện!</p>
                    @endforelse
                </div>

                <form action="{{ route('messages.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id_cong_viec" value="{{ $task->id }}">
                    
                    <div class="flex space-x-2">
                        <input type="text" name="noi_dung" required placeholder="Nhập tin nhắn..."
                               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            Gửi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>