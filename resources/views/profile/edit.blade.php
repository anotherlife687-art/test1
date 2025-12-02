<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

  <div class="col-md-4 mb-4">
     <div class="card profile-card">
        <div class="card-body text-center">
          <img 
            src="{{ $user->profile_photo 
              ? asset('storage/profile_photos/' . $user->profile_photo) 
              : asset('images/default-profile.png') }}" 
            alt="Foto Profil" 
            class="profile-photo mb-3">
     <form action="{{ route('profile.uploadFoto') }}" method="POST" enctype="multipart/form-data" class="mt-3">
            @csrf
            <div class="form-group">
              <label for="photo" class="form-label">Ubah Foto Profil</label>
              <input type="file" name="photo" class="form-control">
            </div>
            <button type="submit" class="btn btn-sm btn-primary mt-2">Upload</button>
          </form>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
