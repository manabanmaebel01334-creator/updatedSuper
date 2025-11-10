<!-- 
This is the new, centralized settings modal file (manager-settings.php).
It is based on the element IDs found in your 'settings-modal.js'.
All manager pages will now include this file. 
-->
<div id="settingsModal" class="fixed inset-0 bg-bg-main bg-opacity-90 backdrop-blur-sm z-[100] flex items-center justify-center p-4 opacity-0 pointer-events-none transition-opacity duration-300" onclick="closeSettingsModal(event, true)">
    <div class="card w-full max-w-4xl max-h-[90vh] flex flex-col transform scale-90 transition-transform duration-300" onclick="event.stopPropagation()">
        
        <div class="p-6 border-b border-border-color/50">
            <div class="flex justify-between items-center">
                <h3 class="text-2xl font-display text-primary">System Settings & Profile</h3>
                <button onclick="closeSettingsModal(event, false)" class="text-text-main hover:text-danger material-icons transition-colors duration-200">close</button>
            </div>
            <p class="text-secondary text-sm mt-1">Manage your profile, password, and theme preferences.</p>
        </div>

        <div class="flex-grow overflow-y-auto p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <!-- Section 1: Profile Information -->
                <div class="md:col-span-2">
                    <form id="profile-form-modal" onsubmit="handleModalProfileUpdate(event)" class="space-y-4">
                        <h4 class="text-lg font-display text-text-main border-b border-border-color/30 pb-2 mb-4">Profile Information</h4>
                        
                        <!-- Profile Picture Upload -->
                        <div class="flex items-center space-x-4">
                            <img id="profile-image-preview" src="https://placehold.co/100x100/1e293b/a8a29e?text=M" alt="Profile Preview" class="w-20 h-20 rounded-full border-2 border-primary object-cover">
                            <div>
                                <label for="profile_picture_upload" class="cursor-pointer primary-button !py-2 !px-4 !text-sm !shadow-none !bg-bg-light !text-primary hover:!bg-bg-main border border-primary/50">
                                    Change Avatar
                                </label>
                                <input type="file" id="profile_picture_upload" class="hidden" accept="image/*" onchange="updateImagePreview(event)">
                                <p class="text-xs text-secondary mt-2">PNG, JPG, or GIF. 1:1 Aspect ratio recommended.</p>
                            </div>
                        </div>

                        <div>
                            <label for="full_name" class="block text-sm font-medium text-secondary mb-1">Full Name</label>
                            <input type="text" id="full_name" name="full_name" required class="w-full bg-bg-light border border-border-color rounded-md p-3 text-text-main focus:ring-primary focus:border-primary">
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="email" class="block text-sm font-medium text-secondary mb-1">Email Address (Username)</label>
                                <input type="email" id="email" name="email" readonly disabled class="w-full bg-bg-main border border-border-color/50 rounded-md p-3 text-secondary cursor-not-allowed" title="Email address cannot be changed.">
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-secondary mb-1">Phone Number</label>
                                <input type="tel" id="phone" name="phone" class="w-full bg-bg-light border border-border-color rounded-md p-3 text-text-main focus:ring-primary focus:border-primary">
                            </div>
                        </div>

                        <div class="pt-2 flex justify-end">
                            <button type="submit" class="primary-button flex items-center">
                                <span class="material-icons mr-2">save</span>
                                Update Profile
                            </button>
                        </div>
                        <p id="profile-status-message" class="text-sm text-center mt-2 hidden"></p>

                    </form>
                </div>

                <!-- Section 2: Security & Preferences -->
                <div class="md:col-span-1 space-y-6">
                    
                    <!-- Change Password -->
                    <form id="password-form-modal" onsubmit="handleChangePassword(event)" class="space-y-4">
                         <h4 class="text-lg font-display text-text-main border-b border-border-color/30 pb-2 mb-4">Change Password</h4>
                        <div>
                            <label for="current_password" class="block text-sm font-medium text-secondary mb-1">Current Password</label>
                            <input type="password" id="current_password" name="current_password" required class="w-full bg-bg-light border border-border-color rounded-md p-3 text-text-main focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label for="new_password" class="block text-sm font-medium text-secondary mb-1">New Password</label>
                            <input type="password" id="new_password" name="new_password" required class="w-full bg-bg-light border border-border-color rounded-md p-3 text-text-main focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label for="confirm_password" class="block text-sm font-medium text-secondary mb-1">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" required class="w-full bg-bg-light border border-border-color rounded-md p-3 text-text-main focus:ring-primary focus:border-primary">
                        </div>
                        <div class="pt-2 flex justify-end">
                            <button type="submit" class="primary-button !bg-warning/80 hover:!bg-warning !text-gray-900 !shadow-none flex items-center">
                                <span class="material-icons mr-2">lock_reset</span>
                                Set Password
                            </button>
                        </div>
                        <p id="password-status-message" class="text-sm text-center mt-2 hidden"></p>
                    </form>

                    <!-- Theme Preferences -->
                    <div>
                        <h4 class="text-lg font-display text-text-main border-b border-border-color/30 pb-2 mb-4">Preferences</h4>
                        <div class="flex justify-between items-center p-3 bg-bg-light rounded-lg">
                            <label for="theme-toggle-modal" class="text-text-main font-medium">Dark Mode</label>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" id="theme-toggle-modal" class="sr-only peer" onchange="toggleModalTheme()">
                                <div class="w-11 h-6 bg-bg-main rounded-full peer peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-primary/50 border border-border-color peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                            </label>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>