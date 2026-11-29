
<x-app-layout>

    <x-slot name="header">
        <div class="profile-page-header">
            <div>
                <h2>MY PROFILE</h2>
                <p>Manage your account and security settings.</p>
            </div>
            <div class="profile-header-icon">👤</div>
        </div>
    </x-slot>

    <div class="gamezone-profile">
        <div class="profile-container">

            <!-- PROFILE INFORMATION -->
            <section class="profile-panel profile-information">
                <div class="profile-panel-heading">
                    <div class="profile-panel-icon">👤</div>
                    <div>
                        <h3>Profile Information</h3>
                        <p>Update your name and email address.</p>
                    </div>
                </div>

                <div class="profile-panel-content">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </section>

            <!-- PASSWORD -->
            <section class="profile-panel profile-password">
                <div class="profile-panel-heading">
                    <div class="profile-panel-icon">🔐</div>
                    <div>
                        <h3>Update Password</h3>
                        <p>Keep your account secure with a strong password.</p>
                    </div>
                </div>

                <div class="profile-panel-content">
                    @include('profile.partials.update-password-form')
                </div>
            </section>

            <!-- DELETE ACCOUNT -->
            <section class="profile-panel profile-danger">
                <div class="profile-panel-heading">
                    <div class="profile-panel-icon">⚠️</div>
                    <div>
                        <h3>Delete Account</h3>
                        <p>Permanently remove your account and data.</p>
                    </div>
                </div>

                <div class="profile-panel-content">
                    @include('profile.partials.delete-user-form')
                </div>
            </section>

        </div>
    </div>

</x-app-layout>
