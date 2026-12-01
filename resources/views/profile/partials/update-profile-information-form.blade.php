<section x-data="{
    imagePreview: null,
    removeAvatar: false,
    currentAvatar: '{{ $user->avatar_url }}',

    handleFileSelect(event) {
        const file = event.target.files[0];
        if (!file) return;

        // Max 2MB validation
        if (file.size > 2 * 1024 * 1024) {
            alert('Image must be less than 2MB');
            event.target.value = '';
            return;
        }

        this.removeAvatar = false;
        const reader = new FileReader();
        reader.onload = (e) => {
            this.imagePreview = e.target.result;
        };
        reader.readAsDataURL(file);
    },

    removeProfilePhoto() {
        this.imagePreview = null;
        this.removeAvatar = true;
        const fileInput = document.getElementById('avatar-input');
        if (fileInput) fileInput.value = '';
    }
}">
    <header class="mb-6">
        <h2 class="text-xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-2">
            <span>Profile Information</span>
        </h2>
        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-1">
            Update your profile photo and display name.
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6"
          onsubmit="const meta = document.querySelector('meta[name=\'csrf-token\']'); if (meta) { const t = this.querySelector('input[name=\'_token\']'); if (t) t.value = meta.content; }">
        @csrf
        @method('patch')

        <input type="hidden" name="remove_avatar" :value="removeAvatar ? '1' : '0'">

        <!-- Profile Photo (Add / Edit / Remove) -->
        <div>
            <x-input-label :value="__('Profile Photo')" class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-2 block" />
            
            <div class="flex items-center gap-5">
                <!-- Avatar Preview Display -->
                <div class="relative shrink-0">
                    <!-- New Upload Preview -->
                    <template x-if="imagePreview">
                        <img :src="imagePreview" alt="Profile preview" class="w-20 h-20 rounded-2xl object-cover border-2 border-[#EC4899] shadow-lg shadow-pink-500/20" />
                    </template>

                    <!-- Existing Saved Avatar -->
                    <template x-if="!imagePreview && currentAvatar && !removeAvatar">
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-2xl object-cover border-2 border-[#EC4899]/50 shadow-md" />
                    </template>

                    <!-- Fallback Letter Initial -->
                    <template x-if="(!imagePreview && (!currentAvatar || removeAvatar))">
                        <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-purple-500 to-indigo-600 border border-white/20 shadow-md flex items-center justify-center font-black text-2xl text-white">
                            {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                        </div>
                    </template>

                    <!-- Online status dot -->
                    <span class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full bg-emerald-500 border-2 border-white dark:border-[#141525]"></span>
                </div>

                <!-- Avatar Actions -->
                <div class="space-y-2">
                    <div class="flex items-center gap-2.5">
                        <!-- Hidden File Input -->
                        <input id="avatar-input"
                               name="avatar"
                               type="file"
                               accept="image/png,image/jpeg,image/jpg,image/webp,image/gif"
                               class="hidden"
                               @change="handleFileSelect($event)" />

                        <!-- Upload / Change Button -->
                        <button type="button"
                                @click="document.getElementById('avatar-input').click()"
                                class="px-3.5 py-2 rounded-xl bg-slate-100 dark:bg-[#1D1F34] hover:bg-slate-200 dark:hover:bg-[#262843] text-slate-800 dark:text-white text-xs font-bold border border-slate-200 dark:border-[#2B2E4D] hover:border-[#EC4899]/50 transition flex items-center gap-1.5 shadow-xs">
                            <svg class="w-3.5 h-3.5 text-[#EC4899]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span x-text="(imagePreview || (currentAvatar && !removeAvatar)) ? 'Change Photo' : 'Upload Photo'"></span>
                        </button>

                        <!-- Remove Button -->
                        <button type="button"
                                x-show="imagePreview || (currentAvatar && !removeAvatar)"
                                @click="removeProfilePhoto()"
                                class="px-3 py-2 rounded-xl bg-rose-50 dark:bg-rose-500/10 hover:bg-rose-100 dark:hover:bg-rose-500/20 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-500/20 text-xs font-bold transition flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            <span>Remove</span>
                        </button>
                    </div>

                    <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium">
                        JPG, PNG, WebP or GIF up to 2MB. Square image recommended.
                    </p>
                </div>
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
        </div>

        <!-- Name (Editable) -->
        <div>
            <x-input-label for="name" :value="__('Display Name')" class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1 block" />
            <input id="name"
                   name="name"
                   type="text"
                   class="block w-full text-xs font-semibold rounded-2xl border-slate-200 dark:border-[#2B2E4E] bg-slate-50 dark:bg-[#181A2E] text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-[#1E2038] focus:border-[#EC4899] focus:ring-2 focus:ring-pink-500/20 px-3.5 py-2.5 transition"
                   value="{{ old('name', $user->name) }}"
                   required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- Email (LOCKED / READONLY - Cannot be changed) -->
        <div>
            <div class="flex items-center justify-between mb-1">
                <x-input-label for="email" :value="__('Email Address')" class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider block" />
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20 text-[10px] font-bold">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    Locked
                </span>
            </div>
            
            <input id="email"
                   type="email"
                   class="block w-full text-xs font-semibold rounded-2xl border-slate-200 dark:border-[#23253F] bg-slate-100 dark:bg-[#101221] text-slate-500 dark:text-slate-400 cursor-not-allowed select-none px-3.5 py-2.5 opacity-80"
                   value="{{ $user->email }}"
                   readonly
                   disabled />

            <p class="text-[11px] text-slate-500 font-medium flex items-center gap-1.5 mt-1.5">
                <svg class="w-3.5 h-3.5 text-amber-500 dark:text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Email address is tied to your account login credentials and cannot be changed.</span>
            </p>
        </div>

        <!-- Save Button & Status -->
        <div class="flex items-center gap-4 pt-2">
            <button type="submit"
                    class="px-5 py-2.5 rounded-2xl bg-gradient-to-r from-[#EC4899] to-[#D92687] hover:opacity-95 text-white text-xs font-black shadow-lg shadow-pink-500/30 transition">
                Save Changes
            </button>

            @if (session('status') === 'profile-updated')
                <div x-data="{ show: true }"
                     x-show="show"
                     x-transition
                     x-init="setTimeout(() => show = false, 3000)"
                     class="flex items-center gap-1.5 text-xs font-bold text-emerald-400 bg-emerald-500/10 border border-emerald-500/20 px-3 py-1.5 rounded-xl">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Profile updated successfully!</span>
                </div>
            @endif
        </div>
    </form>
</section>
