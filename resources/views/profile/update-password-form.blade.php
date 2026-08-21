<div class="update-password-form-container">
    <form wire:submit="updatePassword">

        <!-- Security Guidance Banner -->
        <div class="alert mb-4 border-0 d-flex align-items-center" style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.08) 0%, rgba(37, 99, 235, 0.04) 100%); border-left: 4px solid #3b82f6 !important; border-radius: 12px; padding: 16px 20px;">
            <div class="rounded-circle d-flex align-items-center justify-content-center mr-3 text-primary flex-shrink-0" style="width: 42px; height: 42px; background: rgba(59, 130, 246, 0.12);">
                <i class="fa-solid fa-shield-halved" style="font-size: 1.2rem;"></i>
            </div>
            <div style="font-size: 0.88rem;" class="text-dark">
                <strong>Password Security Tips:</strong> Use at least <strong>8 characters</strong> including uppercase letters, numbers, and symbols to ensure maximum protection for your hospital records.
            </div>
        </div>

        <div class="row">
            <!-- Current Password -->
            <div class="col-12 col-md-8 form-group mb-3">
                <label for="current_password" class="font-weight-600 text-dark mb-1" style="font-size: 0.88rem;">
                    Current Password <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-right-0" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0;">
                            <i class="fa-solid fa-lock text-muted"></i>
                        </span>
                    </div>
                    <input id="current_password" type="password" class="form-control border-left-0 @error('current_password') is-invalid @enderror" wire:model="state.current_password" placeholder="Enter your current password..." autocomplete="current-password" style="border-radius: 0 10px 10px 0; height: 46px; border-color: #e2e8f0;" />
                </div>
                @error('current_password')
                    <div class="text-danger mt-1 font-weight-500" style="font-size: 0.82rem;"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</div>
                @enderror
            </div>

            <!-- New Password -->
            <div class="col-12 col-md-6 form-group mb-3">
                <label for="password" class="font-weight-600 text-dark mb-1" style="font-size: 0.88rem;">
                    New Password <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-right-0" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0;">
                            <i class="fa-solid fa-key text-muted"></i>
                        </span>
                    </div>
                    <input id="password" type="password" class="form-control border-left-0 @error('password') is-invalid @enderror" wire:model="state.password" placeholder="Min. 8 characters..." autocomplete="new-password" style="border-radius: 0 10px 10px 0; height: 46px; border-color: #e2e8f0;" />
                </div>
                @error('password')
                    <div class="text-danger mt-1 font-weight-500" style="font-size: 0.82rem;"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</div>
                @enderror
            </div>

            <!-- Confirm New Password -->
            <div class="col-12 col-md-6 form-group mb-4">
                <label for="password_confirmation" class="font-weight-600 text-dark mb-1" style="font-size: 0.88rem;">
                    Confirm New Password <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-right-0" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0;">
                            <i class="fa-solid fa-circle-check text-muted"></i>
                        </span>
                    </div>
                    <input id="password_confirmation" type="password" class="form-control border-left-0 @error('password_confirmation') is-invalid @enderror" wire:model="state.password_confirmation" placeholder="Re-type new password..." autocomplete="new-password" style="border-radius: 0 10px 10px 0; height: 46px; border-color: #e2e8f0;" />
                </div>
                @error('password_confirmation')
                    <div class="text-danger mt-1 font-weight-500" style="font-size: 0.82rem;"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Form Actions Footer -->
        <div class="d-flex align-items-center justify-content-between pt-3 border-top">
            <div>
                <x-action-message class="text-success font-weight-bold" on="saved">
                    <i class="fa-solid fa-circle-check mr-1"></i> {{ __('Password updated and secured successfully!') }}
                </x-action-message>
            </div>

            <button type="submit" class="btn btn-primary px-4 py-2 font-weight-bold text-white shadow-sm" style="background-color: #00D9A5; border: none; border-radius: 10px; font-size: 0.95rem; min-width: 170px;" wire:loading.attr="disabled" wire:target="updatePassword">
                <span wire:loading.remove wire:target="updatePassword">
                    <i class="fa-solid fa-lock mr-1"></i> Update Password
                </span>
                <span wire:loading wire:target="updatePassword">
                    <i class="fa-solid fa-spinner fa-spin mr-1"></i> Securing...
                </span>
            </button>
        </div>

    </form>
</div>
