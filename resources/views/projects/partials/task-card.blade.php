<div class="bg-white p-3 rounded shadow-sm hover:shadow-md transition-shadow cursor-pointer border border-gray-200"
     onclick="window.location='{{ route('tasks.show', $task->id) }}'">
    <div class="flex justify-between items-start mb-2">
        <h4 class="text-sm font-medium text-gray-900 line-clamp-2">{{ $task->ten_cong_viec }}</h4>
    </div>
    <div class="flex items-center justify-between mt-2">
        <div class="flex items-center space-x-2">
            @if($task->nguoiThucHien)
                 <img class="h-5 w-5 rounded-full" src="{{ $task->nguoiThucHien->duong_dan_avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($task->nguoiThucHien->ten) }}" title="{{ $task->nguoiThucHien->ten }}">
            @endif
             @if($task->tepDinhKem->count() > 0)
                <span class="text-gray-400 text-xs flex items-center">
                    <svg class="h-3 w-3 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                    {{ $task->tepDinhKem->count() }}
                </span>
            @endif
        </div>
        @if($task->ngay_het_han)
            <span class="text-xs {{ $task->isOverdue() ? 'text-red-600 font-bold' : 'text-gray-500' }}">
                {{ $task->ngay_het_han->format('d/m') }}
            </span>
        @endif
    </div>
    <div class="flex flex-wrap gap-1 mt-2">
        @foreach($task->nhan as $tag)
            <span class="px-1.5 py-0.5 rounded text-[10px] font-medium" 
                  style="background-color: {{ $tag->mau_sac }}20; color: {{ $tag->mau_sac }}">
                {{ $tag->ten_nhan }}
            </span>
        @endforeach
    </div>
</div>