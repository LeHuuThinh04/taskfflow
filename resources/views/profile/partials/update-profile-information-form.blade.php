<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Thông tin tài khoản') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            {{ __("Cập nhật thông tin hồ sơ, hình đại diện và email.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div x-data="{ photoName: null, photoPreview: null }" class="col-span-6 sm:col-span-4">
            <input type="file" class="hidden" x-ref="photo" name="duong_dan_avatar"
                   x-on:change="
                        photoName = $refs.photo.files[0].name;
                        const reader = new FileReader();
                        reader.onload = (e) => { photoPreview = e.target.result; };
                        reader.readAsDataURL($refs.photo.files[0]);
                   " />

            <x-input-label for="photo" :value="__('Ảnh đại diện')" />

            <div class="mt-2 flex items-center gap-4">
                <div class="flex-shrink-0" x-show="! photoPreview">
                    <img src="{{ $user->duong_dan_avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($user->ten).'&color=7F9CF5&background=EBF4FF' }}" 
                         alt="{{ $user->ten }}" class="rounded-full h-20 w-20 object-cover shadow-sm ring-2 ring-gray-100">
                </div>

                <div class="flex-shrink-0" x-show="photoPreview" style="display: none;">
                    <span class="block rounded-full w-20 h-20 bg-cover bg-no-repeat bg-center shadow-sm ring-2 ring-indigo-100"
                          x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                    </span>
                </div>

                <x-secondary-button class="mt-2" type="button" x-on:click.prevent="$refs.photo.click()">
                    {{ __('Chọn ảnh mới') }}
                </x-secondary-button>
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('duong_dan_avatar')" />
        </div>

        <div>
            <x-input-label for="ten" :value="__('Họ và tên')" />
            <x-text-input id="ten" name="ten" type="text" 
                          class="mt-1 block w-full" 
                          :value="old('ten', $user->ten)" 
                          required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('ten')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2 p-3 bg-yellow-50 rounded text-sm text-yellow-800">
                    {{ __('Email chưa xác minh.') }}
                    <button form="send-verification" class="underline font-bold hover:text-yellow-900">
                        {{ __('Gửi lại email xác minh.') }}
                    </button>
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Lưu thay đổi') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                   class="text-sm text-green-600 font-medium flex items-center">
                   <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                   {{ __('Đã lưu.') }}
                </p>
            @endif
        </div>
    </form>
</section>