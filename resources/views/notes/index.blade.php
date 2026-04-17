<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ 
        showModal: false, 
        editMode: false, 
        currentNote: null,
        noteTitle: '',
        noteContent: '',
        projectId: '',
        taskId: '',
        openCreate() {
            this.editMode = false;
            this.noteTitle = '';
            this.noteContent = '';
            this.projectId = '';
            this.taskId = '';
            this.showModal = true;
        },
        openEdit(note) {
            this.editMode = true;
            this.currentNote = note;
            this.noteTitle = note.tieu_de;
            this.noteContent = note.noi_dung || '';
            this.projectId = note.id_du_an_lien_ket || '';
            this.taskId = note.id_cong_viec_lien_ket || '';
            this.showModal = true;
        }
    }">
        <div class="mb-6">
            <div class="flex justify-between items-center">
                <h1 class="text-3xl font-bold text-gray-900">Ghi chú cá nhân</h1>
                <button @click="openCreate()" 
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                    + Tạo ghi chú mới
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($notes as $note)
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow border border-gray-200 p-6">
                    <div class="flex justify-between items-start mb-3">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $note->tieu_de }}</h3>
                        <div class="flex space-x-2" x-data>
                            <button @click="openEdit({{ $note->toJson() }})" 
                                    class="text-gray-400 hover:text-indigo-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </button>
                            <form action="{{ route('notes.destroy', $note->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Bạn có chắc chắn muốn xóa ghi chú này?')"
                                        class="text-gray-400 hover:text-red-600">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>

                    <p class="text-sm text-gray-600 mb-4 line-clamp-3">{{ $note->noi_dung }}</p>

                    @if($note->duAn || $note->congViec)
                        <div class="mb-3 text-xs text-gray-500">
                            @if($note->duAn)
                                <span class="inline-flex items-center">
                                    <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                    </svg>
                                    {{ $note->duAn->ten_du_an }}
                                </span>
                            @endif
                            @if($note->congViec)
                                <span class="inline-flex items-center ml-2">
                                    <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    {{ $note->congViec->ten_cong_viec }}
                                </span>
                            @endif
                        </div>
                    @endif

                    @if($note->tepDinhKem->count() > 0)
                        <div class="flex items-center text-xs text-gray-500">
                            <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                            </svg>
                            {{ $note->tepDinhKem->count() }} tệp đính kèm
                        </div>
                    @endif

                    <p class="text-xs text-gray-400 mt-3">{{ $note->created_at->diffForHumans() }}</p>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Chưa có ghi chú nào</h3>
                    <p class="mt-1 text-sm text-gray-500">Bắt đầu bằng cách tạo ghi chú mới.</p>
                </div>
            @endforelse
        </div>

        <!-- Modal -->
        <div x-show="showModal" 
             x-cloak
             class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
             @click.self="showModal = false">
            <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900" x-text="editMode ? 'Chỉnh sửa ghi chú' : 'Tạo ghi chú mới'"></h3>
                    <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form :action="editMode ? `/notes/${currentNote?.id}` : '{{ route('notes.store') }}'" method="POST">
                    @csrf
                    <input type="hidden" name="_method" x-bind:value="editMode ? 'PUT' : 'POST'">

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tiêu đề</label>
                        <input type="text" name="tieu_de" x-model="noteTitle" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nội dung</label>
                        <textarea name="noi_dung" x-model="noteContent" rows="6" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Liên kết dự án</label>
                            <select name="id_du_an_lien_ket" x-model="projectId"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">-- Không liên kết --</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}">{{ $project->ten_du_an }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Liên kết công việc</label>
                            <select name="id_cong_viec_lien_ket" x-model="taskId"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">-- Không liên kết --</option>
                                @foreach($tasks as $task)
                                    <option value="{{ $task->id }}">{{ $task->ten_cong_viec }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" @click="showModal = false" 
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                            Hủy
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">
                            <span x-text="editMode ? 'Cập nhật' : 'Tạo ghi chú'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>