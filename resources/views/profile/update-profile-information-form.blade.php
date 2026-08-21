<div class="personal-details-form-container">
    <form wire:submit="updateProfileInformation">

        <!-- Informational Banner -->
        <div class="alert mb-4 border-0 d-flex align-items-center" style="background: linear-gradient(135deg, rgba(0, 217, 165, 0.12) 0%, rgba(5, 150, 105, 0.08) 100%); border-left: 4px solid #00D9A5 !important; border-radius: 12px; padding: 14px 18px;">
            <i class="fa-solid fa-circle-info mr-3 text-primary" style="font-size: 1.3rem;"></i>
            <div style="font-size: 0.88rem;" class="text-dark">
                <strong>Patient Identity & Contact Data:</strong> Your <strong>NIC</strong> and <strong>Phone Number</strong> are directly linked to your medical records, prescription access, and appointment channeling history.
            </div>
        </div>

        <!-- Profile Photo (if supported) -->
        @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
            <div x-data="{photoName: null, photoPreview: null}" class="mb-4 pb-3 border-bottom">
                <input type="file" id="photo" class="d-none"
                            wire:model.live="photo"
                            x-ref="photo"
                            x-on:change="
                                    photoName = $refs.photo.files[0].name;
                                    const reader = new FileReader();
                                    reader.onload = (e) => {
                                        photoPreview = e.target.result;
                                    };
                                    reader.readAsDataURL($refs.photo.files[0]);
                            " />

                <label class="font-weight-bold text-dark mb-2 d-block" style="font-size: 0.9rem;">Profile Picture</label>

                <div class="d-flex align-items-center">
                    <!-- Current Photo -->
                    <div class="mr-3" x-show="! photoPreview">
                        <img src="{{ $this->user->profile_photo_url }}" alt="{{ $this->user->name }}" class="rounded-circle object-cover" style="width: 75px; height: 75px; border: 3px solid #00D9A5; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                    </div>

                    <!-- Photo Preview -->
                    <div class="mr-3" x-show="photoPreview" style="display: none;">
                        <span class="rounded-circle d-block bg-cover bg-no-repeat bg-center"
                              x-bind:style="'background-image: url(\'' + photoPreview + '\'); width: 75px; height: 75px; border: 3px solid #00D9A5; box-shadow: 0 4px 10px rgba(0,0,0,0.1);'">
                        </span>
                    </div>

                    <div>
                        <button class="btn btn-outline-primary btn-sm font-weight-bold px-3 py-2 mr-2" type="button" x-on:click.prevent="$refs.photo.click()" style="border-radius: 8px;">
                            <i class="fa-solid fa-camera mr-1"></i> Choose New Photo
                        </button>

                        @if ($this->user->profile_photo_path)
                            <button type="button" class="btn btn-outline-danger btn-sm font-weight-bold px-3 py-2" wire:click="deleteProfilePhoto" style="border-radius: 8px;">
                                <i class="fa-solid fa-trash-can mr-1"></i> Remove
                            </button>
                        @endif
                    </div>
                </div>

                @error('photo')
                    <div class="text-danger mt-2 font-weight-500" style="font-size: 0.85rem;"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</div>
                @enderror
            </div>
        @endif

        <!-- Form Fields Grid -->
        <div class="row">
            <!-- Full Name -->
            <div class="col-12 col-md-6 form-group mb-3">
                <label for="name" class="font-weight-600 text-dark mb-1" style="font-size: 0.88rem;">
                    Full Name <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-right-0" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0;">
                            <i class="fa-solid fa-user text-muted"></i>
                        </span>
                    </div>
                    <input id="name" type="text" class="form-control border-left-0 @error('name') is-invalid @enderror" wire:model="state.name" placeholder="e.g. John Silva" required autocomplete="name" style="border-radius: 0 10px 10px 0; height: 46px; border-color: #e2e8f0;" />
                </div>
                @error('name')
                    <div class="text-danger mt-1 font-weight-500" style="font-size: 0.82rem;"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</div>
                @enderror
            </div>

            <!-- Email Address -->
            <div class="col-12 col-md-6 form-group mb-3">
                <label for="email" class="font-weight-600 text-dark mb-1" style="font-size: 0.88rem;">
                    Email Address <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-right-0" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0;">
                            <i class="fa-solid fa-envelope text-muted"></i>
                        </span>
                    </div>
                    <input id="email" type="email" class="form-control border-left-0 @error('email') is-invalid @enderror" wire:model="state.email" placeholder="patient@example.com" required autocomplete="username" style="border-radius: 0 10px 10px 0; height: 46px; border-color: #e2e8f0;" />
                </div>
                @error('email')
                    <div class="text-danger mt-1 font-weight-500" style="font-size: 0.82rem;"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</div>
                @enderror

                @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::emailVerification()) && ! $this->user->hasVerifiedEmail())
                    <p class="text-sm mt-2 text-warning font-weight-500" style="font-size: 0.85rem;">
                        <i class="fa-solid fa-triangle-exclamation mr-1"></i> Your email address is unverified.
                        <button type="button" class="btn btn-link p-0 text-primary font-weight-bold" wire:click.prevent="sendEmailVerification">
                            Click here to re-send verification.
                        </button>
                    </p>

                    @if ($this->verificationLinkSent)
                        <p class="mt-2 font-weight-bold text-success" style="font-size: 0.85rem;">
                            <i class="fa-solid fa-circle-check mr-1"></i> A new verification link has been sent to your email!
                        </p>
                    @endif
                @endif
            </div>

            <!-- Phone Number -->
            <div class="col-12 col-md-6 form-group mb-3">
                <label for="phone" class="font-weight-600 text-dark mb-1" style="font-size: 0.88rem;">
                    Phone Number <span class="text-muted" style="font-size: 0.78rem;">(10-digit Sri Lankan mobile)</span>
                </label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-right-0" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0;">
                            <i class="fa-solid fa-phone text-muted"></i>
                        </span>
                    </div>
                    <input id="phone" type="text" class="form-control border-left-0 @error('phone') is-invalid @enderror" wire:model="state.phone" placeholder="+94 77 123 4567" style="border-radius: 0 10px 10px 0; height: 46px; border-color: #e2e8f0;" />
                </div>
                @error('phone')
                    <div class="text-danger mt-1 font-weight-500" style="font-size: 0.82rem;"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</div>
                @enderror
            </div>

            <!-- National Identity Card (NIC) -->
            <div class="col-12 col-md-6 form-group mb-3">
                <label for="nic" class="font-weight-600 text-dark mb-1" style="font-size: 0.88rem;">
                    National Identity Card (NIC) <span class="text-muted" style="font-size: 0.78rem;">(9 digits + V/X or 12 digits)</span>
                </label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-right-0" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0;">
                            <i class="fa-solid fa-id-card text-muted"></i>
                        </span>
                    </div>
                    <input id="nic" type="text" class="form-control border-left-0 @error('nic') is-invalid @enderror" wire:model="state.nic" placeholder="e.g. 200012345678 or 123456789V" style="border-radius: 0 10px 10px 0; height: 46px; border-color: #e2e8f0;" />
                </div>
                @error('nic')
                    <div class="text-danger mt-1 font-weight-500" style="font-size: 0.82rem;"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</div>
                @enderror
            </div>

            <!-- Residential Address -->
            <div class="col-12 form-group mb-4">
                <label for="address" class="font-weight-600 text-dark mb-1" style="font-size: 0.88rem;">
                    Residential Address
                </label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-right-0 align-items-start pt-2" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0;">
                            <i class="fa-solid fa-map-location-dot text-muted"></i>
                        </span>
                    </div>
                    <textarea id="address" class="form-control border-left-0 @error('address') is-invalid @enderror" rows="3" wire:model="state.address" placeholder="Enter your full residential address (Street, City, Postal Code)..." style="border-radius: 0 10px 10px 0; border-color: #e2e8f0;"></textarea>
                </div>
                @error('address')
                    <div class="text-danger mt-1 font-weight-500" style="font-size: 0.82rem;"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Form Actions Footer -->
        <div class="d-flex align-items-center justify-content-between pt-3 border-top">
            <div>
                <x-action-message class="text-success font-weight-bold" on="saved">
                    <i class="fa-solid fa-circle-check mr-1"></i> {{ __('Personal details updated successfully!') }}
                </x-action-message>
            </div>

            <button type="submit" class="btn btn-primary px-4 py-2 font-weight-bold text-white shadow-sm" style="background-color: #00D9A5; border: none; border-radius: 10px; font-size: 0.95rem; min-width: 160px;" wire:loading.attr="disabled" wire:target="photo, updateProfileInformation">
                <span wire:loading.remove wire:target="updateProfileInformation">
                    <i class="fa-solid fa-floppy-disk mr-1"></i> Save Changes
                </span>
                <span wire:loading wire:target="updateProfileInformation">
                    <i class="fa-solid fa-spinner fa-spin mr-1"></i> Saving...
                </span>
            </button>
        </div>

    </form>
</div>
