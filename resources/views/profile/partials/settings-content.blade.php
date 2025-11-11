<div class="max-w-4xl">
    <h1 class="text-3xl font-bold text-black mb-8">Settings</h1>
    <div class="bg-white rounded-lg p-6 border border-gray-200">
        <!-- This can include the existing profile edit form -->
        @include('profile.partials.update-profile-information-form')
        
        <div class="border-t border-gray-200 my-6"></div>
        
        @include('profile.partials.update-password-form')
        
        <div class="border-t border-gray-200 my-6"></div>
        
        @include('profile.partials.delete-user-form')
    </div>
</div>