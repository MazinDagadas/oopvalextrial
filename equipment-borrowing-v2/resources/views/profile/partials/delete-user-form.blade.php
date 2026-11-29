<section class="space-y-5">
    <header>
        <h3 class="text-lg font-semibold">Delete account</h3>
        <p class="mt-1 text-sm text-slate-500">Once your account is deleted, all of its data is permanently removed. This cannot be undone.</p>
    </header>

    <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="rounded-lg bg-red-600 px-5 py-2 text-sm font-medium text-white hover:bg-red-700">Delete account</button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-5 sm:p-6">
            @csrf
            @method('delete')

            <h3 class="text-lg font-semibold">Are you sure you want to delete your account?</h3>
            <p class="mt-1 text-sm text-slate-500">Enter your password to confirm you want to permanently delete your account.</p>

            <div class="mt-5">
                <label for="password" class="sr-only">Password</label>
                <input id="password" name="password" type="password" placeholder="Password" class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary">
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <button type="button" x-on:click="$dispatch('close')" class="rounded-lg border border-slate-300 px-5 py-2 text-sm font-medium text-slate-700 hover:bg-canvas">Cancel</button>
                <button class="rounded-lg bg-red-600 px-5 py-2 text-sm font-medium text-white hover:bg-red-700">Delete account</button>
            </div>
        </form>
    </x-modal>
</section>
