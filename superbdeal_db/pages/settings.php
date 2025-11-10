<style>
    /* Custom input styling for the dark/neon theme */
    .modal-input {
        background-color: var(--bg-main); /* Dark background */
        color: var(--text-main); /* Light text */
        border: 1px solid var(--border-color); /* Subtle neon border */
        border-radius: 0.5rem; /* rounded-lg */
        padding: 0.75rem;
        transition: all 0.2s;
        width: 100%;
    }
    .modal-input:focus {
        border-color: var(--primary); /* Neon glow on focus */
        outline: none;
        box-shadow: 0 0 5px var(--primary);
    }
    /* Custom file input appearance */
    .file-input-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
    }
    .file-input-wrapper input[type=file] {
        font-size: 100px;
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        cursor: pointer;
    }
    .profile-image-container {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        overflow: hidden;
        border: 3px solid var(--primary);
        box-shadow: 0 0 10px var(--primary-dark);
    }

    /* Tailwind-friendly switch CSS */
    .switch input:checked + .slider {
        background-color: var(--primary); /* Neon background when checked */
    }
    .switch input:checked + .slider:before {
        -webkit-transform: translateX(24px);
        -ms-transform: translateX(24px);
        transform: translateX(24px);
        background-color: var(--bg-dark); /* Dark dot when checked */
    }
    
    /* NEW: Hide the scrollbar for the modal content (Webkit browsers) */
    .modal-content-scroll::-webkit-scrollbar {
        display: none;
    }
    /* NEW: Hide scrollbar for IE/Edge and Firefox (Fallback) */
    .modal-content-scroll {
        -ms-overflow-style: none;  /* IE and Edge */
        scrollbar-width: none;  /* Firefox */
    }
</style>

<div id="settingsModal" 
     class="fixed inset-0 bg-black/75 z-[100] flex items-center justify-center transition-opacity duration-300 opacity-0 pointer-events-none" 
     onclick="closeSettingsModal(event, true)">
    
    <div class="card w-full max-w-2xl mx-4 p-8 transform transition-all duration-300 scale-90 max-h-[90vh] flex flex-col" 
         onclick="event.stopPropagation()">
        
        <div class="flex justify-between items-center border-b border-border-color pb-4 mb-6 flex-shrink-0">
            <h3 class="text-2xl font-display text-primary">User Settings</h3>
            <button onclick="closeSettingsModal(event)" 
                    class="text-text-main hover:text-danger transition-colors p-1 rounded-full hover:bg-bg-light">
                <span class="material-icons">close</span>
            </button>
        </div>
        
        <div class="space-y-8 overflow-y-auto modal-content-scroll">
            
            <section>
                <h4 class="text-xl font-display text-text-main mb-4 flex items-center">
                    <span class="material-icons mr-2 text-primary">account_circle</span>
                    Profile Information
                </h4>
                
                <form onsubmit="handleModalProfileUpdate(event)" class="space-y-6">
                    
                    <div class="flex flex-col sm:flex-row items-center space-y-4 sm:space-y-0 sm:space-x-6">
                        <div class="profile-image-container flex-shrink-0">
                            <img id="profile-image-preview" 
                                 src="" 
                                 onerror="this.src='https://placehold.co/100x100/1e293b/a8a29e?text=ST'" 
                                 alt="Profile Avatar" 
                                 class="w-full h-full object-cover"/>
                        </div>
                        <div class="flex-grow">
                            <label class="block text-sm font-medium text-secondary mb-1">Update Avatar</label>
                            <div class="file-input-wrapper">
                                <button type="button" class="secondary-button text-sm">
                                    <span class="material-icons text-base mr-2">cloud_upload</span>
                                    Choose File
                                </button>
                                <input type="file" id="profile_image" name="profile_image" accept="image/*" 
                                       onchange="updateImagePreview(event)">
                            </div>
                            <p class="text-xs text-secondary mt-2">Max file size 5MB. PNG or JPG only.</p>
                        </div>
                    </div>
                    
                    <div>
                        <label for="full_name" class="block text-sm font-medium text-secondary mb-1">Full Name</label>
                        <input type="text" id="full_name" value="Staff User" required class="modal-input"/>
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-secondary mb-1">Email Address</label>
                        <input type="email" id="email" value="staff@portal.com" required class="modal-input" readonly disabled/>
                        <p class="text-xs text-secondary mt-1">Email cannot be changed here.</p>
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-secondary mb-1">Phone Number</label>
                        <input type="tel" id="phone" value="555-123-4567" class="modal-input"/>
                    </div>

                    <p id="profile-status-message" class="text-sm text-success hidden"></p>

                    <div class="pt-4 text-right">
                        <button type="submit" class="primary-button text-sm flex items-center ml-auto">
                            <span class="material-icons mr-2 text-base">save</span>
                            Save Profile
                        </button>
                    </div>
                </form>
            </section>
            
            <div class="border-t border-border-color/50"></div>

            <section>
                <h4 class="text-xl font-display text-text-main mb-4 flex items-center">
                    <span class="material-icons mr-2 text-primary">desktop_windows</span>
                    Interface Preferences
                </h4>
                
                <div class="flex justify-between items-center py-2">
                    <span class="text-text-main">Dark Mode</span>
                    <label class="switch relative inline-block w-12 h-6">
                        <input type="checkbox" id="theme-toggle-modal" onchange="toggleModalTheme()" class="opacity-0 w-0 h-0">
                        <span class="slider absolute cursor-pointer top-0 left-0 right-0 bottom-0 bg-bg-light transition-colors duration-300 rounded-full before:absolute before:content-[''] before:h-5 before:w-5 before:left-0.5 before:bottom-0.5 before:bg-text-main before:rounded-full before:transition-transform before:duration-300 before:shadow-md"></span>
                    </label>
                </div>
            </section>

            <div class="border-t border-border-color/50"></div>

            <section>
                <h4 class="text-xl font-display text-text-main mb-4 flex items-center">
                    <span class="material-icons mr-2 text-primary">lock</span>
                    Change Password
                </h4>
                
                <form onsubmit="handleChangePassword(event)" class="space-y-4">
                    
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-secondary mb-1">Current Password</label>
                        <input type="password" id="current_password" required class="modal-input"/>
                    </div>
                    
                    <div>
                        <label for="new_password" class="block text-sm font-medium text-secondary mb-1">New Password</label>
                        <input type="password" id="new_password" required class="modal-input"/>
                    </div>
                    
                    <div>
                        <label for="confirm_password" class="block text-sm font-medium text-secondary mb-1">Confirm New Password</label>
                        <input type="password" id="confirm_password" required class="modal-input"/>
                    </div>

                    <p id="password-status-message" class="text-sm text-success hidden"></p>

                    <div class="pt-4 text-right">
                        <button type="submit" class="primary-button text-sm flex items-center ml-auto bg-danger">
                            <span class="material-icons mr-2 text-base">vpn_key</span>
                            Update Password
                        </button>
                    </div>
                </form>
            </section>
            
        </div>
        
    </div>
</div>
<script src="../../assets/js/settings-modal.js"></script>
<script src="../../assets/js/profile.js"></script>