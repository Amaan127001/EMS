import './bootstrap';

$(function () {

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        }
    });

    //Registration form

    //profile picture
    $("#profilePicInput").on('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $('#previewImage').attr('src', e.target.result).removeClass('hidden');
            };
            reader.readAsDataURL(file);
        }
    });

    //qualifications
    let qualificationCount = 1;
    $('#addQualification').on('click', function () {
        qualificationCount++;
        const newQualification = $(`
        <div class="qualification-item flex gap-2">
            <div class="flex-1">
                <label class="block text-xs text-gray-600 mb-1">Qualification ${qualificationCount}</label>
                <input type="text" name="qualifications[]" placeholder="e.g., Master's Degree"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
            </div>
            <button type="button" class="remove-qualification mt-6 text-red-500 hover:text-red-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                    </path>
                </svg>
            </button>
        </div>
    `);

        $('#qualificationsContainer').append(newQualification);
    });

    $('#qualificationsContainer').on('click', '.remove-qualification', function () {
        $(this).closest('.qualification-item').remove();
        updateQualificationLabels();
    });

    function updateQualificationLabels() {
        const $items = $('.qualification-item');
        qualificationCount = $items.length;

        $items.each(function (index) {
            const $label = $(this).find('label');
            if ($label.length) {
                $label.text(`Qualification ${index + 1}`);
            }
        });
    }

    //experience
    let experienceCount = 1;
    $('#addExperience').on('click', () => {
        experienceCount++;
        const newExperience = $(`<div class="experience-item flex gap-2">
                            <div class="flex-1">
                    <label class="block text-xs text-gray-600 mb-1">Experience ${experienceCount}</label>
                    <input type="text" name="experiences[]" placeholder="e.g., Senior Developer at XYZ Corp"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                </div>
                <button type="button" class="remove-experience mt-6 text-red-500 hover:text-red-700 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>
                        </div>`);
        $('#experiencesContainer').append(newExperience);
    });

    $('#experiencesContainer').on('click', '.remove-experience', function () {
        $(this).closest('.experience-item').remove();
        updateExperienceLabels();
    })

    function updateExperienceLabels() {
        const $items = $('.experience-item');
        experienceCount = $items.length;

        $items.each(function (index) {
            const $label = $(this).find('label');
            if ($label.length) {
                $label.text(`Experience ${index + 1}`);
            }
        });
    }

    //Same as permanent address checkbox
    $('#sameAsPermAddress').on('change', function () {
        if ($(this).is(':checked')) {
            $('input[name="current_line1"]').val($('input[name="permanent_line1"]').val());
            $('input[name="current_line2"]').val($('input[name="permanent_line2"]').val());
            $('input[name="current_city"]').val($('input[name="permanent_city"]').val());
            $('select[name="current_state"]').val($('select[name="permanent_state"]').val());
        } else {
            $('input[name="current_line1"]').val('');
            $('input[name="current_line2"]').val('');
            $('input[name="current_city"]').val('');
            $('select[name="current_state"]').val('');
        }
    });

    $("#registrationForm").on('submit', function (e) {
        e.preventDefault();

        // Remove empty qualification and experience fields before submitting
        $('input[name="qualifications[]"]').each(function () {
            if ($(this).val().trim() === '') {
                $(this).remove();
            }
        });

        $('input[name="experiences[]"]').each(function () {
            if ($(this).val().trim() === '') {
                $(this).remove();
            }
        });

        const formData = new FormData(this);

        const file = formData.get('profile_pic');
        const name = formData.get('name');
        const dobValue = formData.get('dob');
        const dobDate = new Date(dobValue);
        const email = formData.get('email');
        const password = formData.get('password');
        const conpassword = formData.get('password_confirmation');

        const per_l1 = formData.get('permanent_line1');
        const per_l2 = formData.get('permanent_line2');
        const per_c = formData.get('permanent_city');
        const per_s = formData.get('permanent_state');

        const cur_l1 = formData.get('current_line1');
        const cur_l2 = formData.get('current_line2');
        const cur_c = formData.get('current_city');
        const cur_s = formData.get('current_state');

        if (!file || file.size === 0) {
            showToast('Please select a profile picture.', true);
            return;
        }
        if (!name || name.trim() === '') {
            showToast('Please enter your name.', true);
            $('#name').removeClass('border-gray-300').addClass('border-red-500').focus();
            return;
        }
        if (!dobValue || isNaN(dobDate.getTime())) {
            showToast('Please enter your dob.', true);
            $('#dob').removeClass('border-gray-300').addClass('border-red-500').focus();
            return;
        }
        if (!isValidEmail(email)) {
            showToast('Please enter a valid email address.', true);
            $('#email').removeClass('border-gray-300').addClass('border-red-500').focus();
            return;
        }
        if (!password || password.length < 6) {
            showToast('Password must be at least 6 characters long.', true);
            $('#pass').removeClass('border-gray-300').addClass('border-red-500').focus();
            return;
        }
        if (password !== conpassword) {
            showToast('Passwords do not match.', true);
            $('#conpass').removeClass('border-gray-300').addClass('border-red-500').focus();
            return;
        }
        if (!per_l1 || per_l1.trim() === '' || !per_c || per_c.trim() === '' || !per_s || per_s.trim() === '') {
            showToast('Please fill all required permanent address fields.', true);
            return;
        }
        if (!cur_l1 || cur_l1.trim() === '' || !cur_c || cur_c.trim() === '' || !cur_s || cur_s.trim() === '') {
            showToast('Please fill all required current address fields.', true);
            return;
        }

        $('#reg-btn').prop('disabled', true).text('Registering...');

        $.ajax({
            url: '/register',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.success) {
                    showToast('Registration successful! Redirecting...');
                    window.location.href = response.redirect || '/dashboard';
                }
            },
            error: function (xhr) {
                $('#reg-btn').prop('disabled', false).text('Sign Up');
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;

                    if (errors.email) {
                        showToast("Email already exists!, try another", true); // "The email has already been taken."
                        return;
                    }

                    if (errors.name) showToast("Enter correct Name!, retry", true);
                    if (errors.password) showToast("Correctly enter password!, retry", true);
                    if (errors.dob) showToast(`${errors.dob[0]}!, retry`, true);
                } else {
                    showToast('Something went wrong. Please try again.', true);
                }
            }
        });

    });


    //Login

    // Clear error on input
    $('#email, #password').on('input', function () {
        $(this).removeClass('border-red-500');
        $('#' + $(this).attr('id') + '-error').addClass('hidden').text('');
        $('#general-error').addClass('hidden').text('');
    });

    // Email validation
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Form submission
    $('#loginForm').on('submit', function (e) {
        e.preventDefault();

        // Clear previous errors
        $('.error-message').addClass('hidden').text('');
        $('#email, #password').removeClass('border-red-500');
        $('#general-error').addClass('hidden').text('');

        const email = $('#email').val().trim();
        const password = $('#password').val().trim();
        let hasError = false;

        // Frontend validation
        if (!email) {
            $('#email').addClass('border-red-500');
            $('#email-error').removeClass('hidden').text('Email address is required');
            hasError = true;
        } else if (!isValidEmail(email)) {
            $('#email').addClass('border-red-500');
            $('#email-error').removeClass('hidden').text('Please enter a valid email address');
            hasError = true;
        }

        if (!password) {
            $('#password').addClass('border-red-500');
            $('#password-error').removeClass('hidden').text('Password is required');
            hasError = true;
        } else if (password.length < 6) {
            $('#password').addClass('border-red-500');
            $('#password-error').removeClass('hidden').text('Password must be at least 6 characters');
            hasError = true;
        }

        if (hasError) {
            return;
        }

        // Disable button and show loading
        const $loginBtn = $('#loginBtn');
        const originalText = $loginBtn.text();
        $loginBtn.prop('disabled', true).text('Logging in...');

        let ajaxUrl = window.location.pathname.startsWith('/admin') ? '/admin/login' : '/login';

        // AJAX request
        $.ajax({
            url: ajaxUrl,
            method: 'POST',
            data: {
                email: email,
                password: password
            },
            success: function (response) {
                if (response.success) {
                    // Redirect on success
                    window.location.href = response.redirect;
                }
            },
            error: function (xhr) {
                // Re-enable button
                $loginBtn.prop('disabled', false).text(originalText);

                if (xhr.status === 422) {
                    // Validation errors
                    const errors = xhr.responseJSON.errors;
                    if (errors.email) {
                        $('#email').addClass('border-red-500');
                        $('#email-error').removeClass('hidden').text(errors.email[0]);
                    }
                    if (errors.password) {
                        $('#password').addClass('border-red-500');
                        $('#password-error').removeClass('hidden').text(errors.password[0]);
                    }
                } else if (xhr.status === 401) {
                    // Authentication failed
                    $('#general-error').removeClass('hidden').text(xhr.responseJSON.message || 'Invalid email or password');
                } else if (xhr.status === 403) {
                    $('#general-error').removeClass('hidden').text(xhr.responseJSON.message || 'Invalid email or password');
                } else {
                    // Other errors
                    $('#general-error').removeClass('hidden').text('An error occurred. Please try again.');
                }
            }
        });
    });

    // Enter key support
    $('#email, #password').on('keypress', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            $('#loginForm').submit();
        }
    });



    //Dashboard


    function showToast(message, isError = false) {
        const toast = $('#toast');
        $('#toast-message').text(message);
        toast.removeClass('bg-green-500 bg-red-500').addClass(isError ? 'bg-red-500' : 'bg-green-500');
        toast.removeClass('hidden');
        setTimeout(() => toast.addClass('hidden'), 3000);
    }

    // Profile Picture Upload
    $('[data-field="profile_pic"]').on('click', function () {
        $('#profile-pic-input').click();
    });

    $('#profile-pic-input').on('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;

        const formData = new FormData();
        formData.append('profile_pic', file);

        const userId = $(this).closest('div[data-user-id]').data('user-id');

        $.ajax({
            url: `/profile/update/${userId}`,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.success) {
                    $('#profile-pic-img').attr('src', response.profile_pic_url);
                    showToast('Profile picture updated successfully');
                }
            },
            error: function () {
                showToast('Failed to update profile picture', true);
            }
        });
    });

    // Generic Edit/Save for Profile Fields
    $('.edit-trigger').on('click', function () {
        const field = $(this).data('field');
        $(`#${field}-display`).addClass('hidden');
        $(`#${field}-input`).removeClass('hidden').focus();
        $(this).addClass('hidden');
        $(`.save-trigger[data-field="${field}"]`).removeClass('hidden');
    });

    $('.save-trigger').on('click', function () {
        const field = $(this).data('field');
        const value = $(`#${field}-input`).val().trim();

        if (!value) {
            showToast('Field cannot be empty', true);
            $(`#${field}-input`).focus();
            return;
        }

        let data = {};
        let endpoint = '';
        let userId = $(this).closest('div[data-user-id]').data('user-id');

        if (field === 'name' || field === 'dob') {
            data[field] = value;
            endpoint = `/profile/update/${userId}`;
        } else if (field.startsWith('current-') || field.startsWith('permanent-')) {
            const [addressType, addressField] = field.split('-');
            data[addressType] = {};
            data[addressType][addressField] = value;
            endpoint = `/profile/addresses/${userId}`;
        }

        $.ajax({
            url: endpoint,
            method: 'POST',
            data: data,
            success: function (response) {
                if (response.success) {
                    if (field === 'dob' && value) {
                        const date = new Date(value);
                        const formatted = date.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });
                        $(`#${field}-display`).text('DOB - ' + formatted);
                    } else {
                        $(`#${field}-display`).text(value || 'Not set');
                    }
                    $(`#${field}-input`).addClass('hidden');
                    $(`#${field}-display`).removeClass('hidden');
                    $(`.save-trigger[data-field="${field}"]`).addClass('hidden');
                    $(`.edit-trigger[data-field="${field}"]`).removeClass('hidden');
                    showToast(response.message);
                }
            },
            error: function (xhr) {
                showToast(xhr.responseJSON?.message || 'Update failed', true);
            }
        });
    });



    // Qualifications Management


    $(document).on('click', '.edit-qual-btn', function () {
        const id = $(this).data('id');
        const container = $(this).closest('div[data-id]');
        container.find('.qual-title-display').addClass('hidden');
        container.find('.qual-title-input').removeClass('hidden').focus();
        container.find('.edit-qual-btn').addClass('hidden');
        container.find('.save-qual-btn').removeClass('hidden');
    });

    $(document).on('click', '.save-qual-btn', function () {
        const id = $(this).data('id');
        const container = $(this).closest('div[data-id]');
        const title = container.find('.qual-title-input').val().trim();

        if (!title) {
            showToast('Empty qualification title!', true);
            container.find('.qual-title-input').focus();
            return;
        }

        $.ajax({
            url: `/qualifications/${id}`,
            method: 'PUT',
            data: { title: title },
            success: function (response) {
                if (response.success) {
                    container.find('.qual-title-display').text(title).removeClass('hidden');
                    container.find('.qual-title-input').addClass('hidden');
                    container.find('.save-qual-btn').addClass('hidden');
                    container.find('.edit-qual-btn').removeClass('hidden');
                    showToast('Qualification updated successfully');
                }
            },
            error: function (xhr) {
                showToast('Failed to update qualification : ' + xhr.responseJSON?.message, true);
            }
        });
    });

    $(document).on('click', '.delete-qual-btn', function () {
        if (!confirm('Are you sure you want to delete this qualification?')) return;

        const id = $(this).data('id');
        const container = $(this).closest('div[data-id]');

        $.ajax({
            url: `/qualifications/${id}`,
            method: 'DELETE',
            success: function (response) {
                if (response.success) {
                    container.fadeOut(300, function () {
                        $(this).remove();
                        if ($('#qualifications-list [data-id]').length === 0) {
                            $('#qualifications-list').html('<p class="text-gray-500 text-sm">No qualifications added yet.</p>');
                        }
                    });
                    showToast('Qualification deleted successfully');
                }
            },
            error: function () {
                showToast('Failed to delete qualification', true);
            }
        });
    });

    // Qualifications - Add (Dynamic Input Field)
    $('#add-qualification-btn').on('click', function () {
        // Remove empty state message if exists
        $('#qualifications-list p').remove();

        // Create new unsaved qualification item
        const tempId = 'temp_' + Date.now();
        const newItem = `
            <div class="qualification-item relative group flex items-center justify-between bg-blue-50 border-2 border-blue-300 rounded-lg p-3 transition-colors" data-temp-id="${tempId}">
                <input type="text" 
                       class="new-qual-input flex-1 border-b-2 border-blue-500 focus:outline-none bg-transparent text-gray-700 placeholder-gray-400" 
                       placeholder="Enter qualification title..."
                       autofocus>
                <div class="flex items-center space-x-2 ml-2">
                    <button class="save-new-qual-btn" data-temp-id="${tempId}">
                        <svg class="w-5 h-5 text-green-600 hover:text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </button>
                    <button class="cancel-new-qual-btn" data-temp-id="${tempId}">
                        <svg class="w-5 h-5 text-red-600 hover:text-red-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        `;

        $('#qualifications-list').append(newItem);
        $(`[data-temp-id="${tempId}"] .new-qual-input`).focus();
    });

    // Save New Qualification
    $(document).on('click', '.save-new-qual-btn', function () {
        const tempId = $(this).data('temp-id');
        const container = $(`[data-temp-id="${tempId}"]`);
        const title = container.find('.new-qual-input').val().trim();

        if (!title) {
            showToast('Please enter a qualification title', true);
            container.find('.new-qual-input').focus();
            return;
        }

        // Disable buttons during save
        $(this).prop('disabled', true);
        container.find('.cancel-new-qual-btn').prop('disabled', true);

        $.ajax({
            url: '/qualifications',
            method: 'POST',
            data: { title: title },
            success: function (response) {
                if (response.success) {
                    // Replace temp item with saved item
                    const savedItem = `
                        <div class="relative group flex items-center justify-between bg-gray-50 rounded-lg p-3 hover:bg-gray-100 transition-colors" data-id="${response.qualification.id}" style="display:none;">
                            <span class="qual-title-display text-gray-700">${response.qualification.title}</span>
                            <input type="text" class="qual-title-input hidden w-full border-b-2 border-blue-500 focus:outline-none bg-transparent" value="${response.qualification.title}">
                            <div class="flex items-center space-x-2">
                                <button class="opacity-0 group-hover:opacity-100 transition-opacity edit-qual-btn" data-id="${response.qualification.id}">
                                    <svg class="w-4 h-4 text-gray-600 hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                    </svg>
                                </button>
                                <button class="hidden save-qual-btn" data-id="${response.qualification.id}">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </button>
                                <button class="opacity-0 group-hover:opacity-100 transition-opacity delete-qual-btn" data-id="${response.qualification.id}">
                                    <svg class="w-4 h-4 text-red-600 hover:text-red-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    `;

                    container.replaceWith(savedItem);
                    $(`[data-id="${response.qualification.id}"]`).fadeIn(300);
                    showToast('Qualification added successfully');
                }
            },
            error: function (xhr) {
                // Re-enable buttons on error
                container.find('.save-new-qual-btn').prop('disabled', false);
                container.find('.cancel-new-qual-btn').prop('disabled', false);
                showToast(xhr.responseJSON?.message || 'Failed to add qualification', true);
            }
        });
    });

    // Cancel New Qualification
    $(document).on('click', '.cancel-new-qual-btn', function () {
        const tempId = $(this).data('temp-id');
        $(`[data-temp-id="${tempId}"]`).fadeOut(300, function () {
            $(this).remove();

            // Show empty state if no qualifications
            if ($('#qualifications-list').children().length === 0) {
                $('#qualifications-list').html('<p class="text-gray-500 text-sm">No qualifications added yet.</p>');
            }
        });
    });

    // Allow Enter key to save new qualification
    $(document).on('keypress', '.new-qual-input', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            const tempId = $(this).closest('[data-temp-id]').data('temp-id');
            $(`.save-new-qual-btn[data-temp-id="${tempId}"]`).click();
        }
    });

    // Allow Escape key to cancel new qualification
    $(document).on('keydown', '.new-qual-input', function (e) {
        if (e.which === 27) {
            e.preventDefault();
            const tempId = $(this).closest('[data-temp-id]').data('temp-id');
            $(`.cancel-new-qual-btn[data-temp-id="${tempId}"]`).click();
        }
    });

    // Experiences Management
    $(document).on('click', '.edit-exp-btn', function () {
        const id = $(this).data('id');
        const container = $(this).closest('div[data-id]');
        container.find('.exp-title-display').addClass('hidden');
        container.find('.exp-title-input').removeClass('hidden').focus();
        container.find('.edit-exp-btn').addClass('hidden');
        container.find('.save-exp-btn').removeClass('hidden');
    });

    $(document).on('click', '.save-exp-btn', function () {
        const id = $(this).data('id');
        const container = $(this).closest('div[data-id]');
        const title = container.find('.exp-title-input').val().trim();

        if (!title) {
            showToast('Empty experience title!', true);
            container.find('.exp-title-input').focus();
            return;
        }

        $.ajax({
            url: `/experiences/${id}`,
            method: 'PUT',
            data: { title: title },
            success: function (response) {
                if (response.success) {
                    container.find('.exp-title-display').text(title).removeClass('hidden');
                    container.find('.exp-title-input').addClass('hidden');
                    container.find('.save-exp-btn').addClass('hidden');
                    container.find('.edit-exp-btn').removeClass('hidden');
                    showToast('Experience updated successfully');
                }
            },
            error: function () {
                showToast('Failed to update experience', true);
            }
        });
    });

    $(document).on('click', '.delete-exp-btn', function () {
        if (!confirm('Are you sure you want to delete this experience?')) return;

        const id = $(this).data('id');
        const container = $(this).closest('div[data-id]');

        $.ajax({
            url: `/experiences/${id}`,
            method: 'DELETE',
            success: function (response) {
                if (response.success) {
                    container.fadeOut(300, function () {
                        $(this).remove();
                        if ($('#experiences-list [data-id]').length === 0) {
                            $('#experiences-list').html('<p class="text-gray-500 text-sm">No experiences added yet.</p>');
                        }
                    });
                    showToast('Experience deleted successfully');
                }
            },
            error: function () {
                showToast('Failed to delete experience', true);
            }
        });
    });

    // Experiences - Add (Dynamic Input Field)
    $('#add-experience-btn').on('click', function () {
        // Remove empty state message if exists
        $('#experiences-list p').remove();

        // Create new unsaved experience item
        const tempId = 'temp_' + Date.now();
        const newItem = `
            <div class="experience-item relative group flex items-center justify-between bg-blue-50 border-2 border-blue-300 rounded-lg p-3 transition-colors" data-temp-id="${tempId}">
                <input type="text" 
                       class="new-exp-input flex-1 border-b-2 border-blue-500 focus:outline-none bg-transparent text-gray-700 placeholder-gray-400" 
                       placeholder="Enter experience title..."
                       autofocus>
                <div class="flex items-center space-x-2 ml-2">
                    <button class="save-new-exp-btn" data-temp-id="${tempId}">
                        <svg class="w-5 h-5 text-green-600 hover:text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </button>
                    <button class="cancel-new-exp-btn" data-temp-id="${tempId}">
                        <svg class="w-5 h-5 text-red-600 hover:text-red-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        `;

        $('#experiences-list').append(newItem);
        $(`[data-temp-id="${tempId}"] .new-exp-input`).focus();
    });

    // Save New Experience (Event Delegation)
    $(document).on('click', '.save-new-exp-btn', function () {
        const tempId = $(this).data('temp-id');
        const container = $(`[data-temp-id="${tempId}"]`);
        const title = container.find('.new-exp-input').val().trim();

        if (!title) {
            showToast('Please enter an experience title', true);
            container.find('.new-exp-input').focus();
            return;
        }

        // Disable buttons during save
        $(this).prop('disabled', true);
        container.find('.cancel-new-exp-btn').prop('disabled', true);

        $.ajax({
            url: '/experiences',
            method: 'POST',
            data: { title: title },
            success: function (response) {
                if (response.success) {
                    // Replace temp item with saved item
                    const savedItem = `
                        <div class="relative group flex items-center justify-between bg-gray-50 rounded-lg p-3 hover:bg-gray-100 transition-colors" data-id="${response.experience.id}" style="display:none;">
                            <span class="exp-title-display text-gray-700">${response.experience.title}</span>
                            <input type="text" class="exp-title-input hidden w-full border-b-2 border-blue-500 focus:outline-none bg-transparent" value="${response.experience.title}">
                            <div class="flex items-center space-x-2">
                                <button class="opacity-0 group-hover:opacity-100 transition-opacity edit-exp-btn" data-id="${response.experience.id}">
                                    <svg class="w-4 h-4 text-gray-600 hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                    </svg>
                                </button>
                                <button class="hidden save-exp-btn" data-id="${response.experience.id}">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </button>
                                <button class="opacity-0 group-hover:opacity-100 transition-opacity delete-exp-btn" data-id="${response.experience.id}">
                                    <svg class="w-4 h-4 text-red-600 hover:text-red-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    `;

                    container.replaceWith(savedItem);
                    $(`[data-id="${response.experience.id}"]`).fadeIn(300);
                    showToast('Experience added successfully');
                }
            },
            error: function (xhr) {
                // Re-enable buttons on error
                container.find('.save-new-exp-btn').prop('disabled', false);
                container.find('.cancel-new-exp-btn').prop('disabled', false);
                showToast(xhr.responseJSON?.message || 'Failed to add experience', true);
            }
        });
    });

    // Cancel New Experience
    $(document).on('click', '.cancel-new-exp-btn', function () {
        const tempId = $(this).data('temp-id');
        $(`[data-temp-id="${tempId}"]`).fadeOut(300, function () {
            $(this).remove();

            // Show empty state if no experiences
            if ($('#experiences-list').children().length === 0) {
                $('#experiences-list').html('<p class="text-gray-500 text-sm">No experiences added yet.</p>');
            }
        });
    });

    // Allow Enter key to save new experience
    $(document).on('keypress', '.new-exp-input', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            const tempId = $(this).closest('[data-temp-id]').data('temp-id');
            $(`.save-new-exp-btn[data-temp-id="${tempId}"]`).click();
        }
    });

    // Allow Escape key to cancel new experience
    $(document).on('keydown', '.new-exp-input', function (e) {
        if (e.which === 27) {
            e.preventDefault();
            const tempId = $(this).closest('[data-temp-id]').data('temp-id');
            $(`.cancel-new-exp-btn[data-temp-id="${tempId}"]`).click();
        }
    });



    // Admin


    // Escape helpers to avoid HTML injection
    function escHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // Open user modal (delegated handler)
    $(document).on('click', '.view-user-btn', function (e) {
        e.preventDefault();
        const userId = $(this).data('user-id');
        if (!userId) return;
        loadUserIntoModal(userId);
    });

    // Load user details via AJAX and render in modal
    function loadUserIntoModal(userId) {
        // show spinner
        $('#modalContent').html('<div class="text-center py-8"><div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div></div>');
        $('#userModal').removeClass('hidden');

        $.ajax({
            url: '/admin/users/' + userId,
            method: 'GET',
            dataType: 'json',
            success: function (res) {
                if (res && (res.success === true || res.status === 'success')) {
                    // server returns { success: true, data: { ... } }
                    const user = res.data || res;
                    renderUserModal(user);
                } else if (res && res.data && (res.data.name || res.data.email)) {
                    renderUserModal(res.data);
                } else {
                    const msg = (res && res.message) ? res.message : 'Failed to load user details';
                    showToast(msg, true);
                    closeModal();
                }
            },
            error: function (xhr) {
                let message = 'An error occurred while loading user details';
                if (xhr.responseJSON && xhr.responseJSON.message) message = xhr.responseJSON.message;
                showToast(message, true);
                closeModal();
            }
        });
    }

    // Render modal content from user object returned by controller
    function renderUserModal(user) {
        // Normalize profile pic
        let profilePic = user.profile_pic || user.profile_pic_url || '';
        if (profilePic && !/^https?:\/\//i.test(profilePic)) {
            // relative path -> assume storage path (prefix /storage)
            if (!profilePic.startsWith('/')) profilePic = '/storage/' + profilePic;
        }
        const avatarUrl = profilePic || ('https://ui-avatars.com/api/?name=' + encodeURIComponent(user.name || '') + '&background=random');

        const dobLine = user.dob ? `<p class="text-sm text-gray-500 mt-1">DOB: ${escHtml(user.dob)}${user.age ? ' (Age: ' + escHtml(user.age) + ')' : ''}</p>` : '';
        const adminBadge = user.is_admin ? '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-100 text-purple-800 mt-2">Admin</span>' : '';

        // Qualifications
        let qualHtml = '<p class="text-gray-500 text-sm">No qualifications added</p>';
        if (Array.isArray(user.qualifications) && user.qualifications.length) {
            qualHtml = '<ul class="space-y-2">';
            user.qualifications.forEach(function (q) {
                qualHtml += `<li class="flex items-center text-gray-700"><svg class="w-4 h-4 mr-2 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>${escHtml(q.title || q)}</li>`;
            });
            qualHtml += '</ul>';
        }

        // Experiences
        let expHtml = '<p class="text-gray-500 text-sm">No experiences added</p>';
        if (Array.isArray(user.experiences) && user.experiences.length) {
            expHtml = '<ul class="space-y-2">';
            user.experiences.forEach(function (ex) {
                expHtml += `<li class="flex items-center text-gray-700"><svg class="w-4 h-4 mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>${escHtml(ex.title || ex)}</li>`;
            });
            expHtml += '</ul>';
        }

        // Addresses
        const cur = user.current_address || user.currentAdd || null;
        const perm = user.permanent_address || user.permanentAdd || null;

        const curAddrHtml = (cur && (cur.line1 || cur.line2 || cur.city || cur.state)) ?
            `<div class="text-gray-700 text-sm space-y-1">
                ${cur.line1 ? `<p>${escHtml(cur.line1)}</p>` : ''}
                ${cur.line2 ? `<p>${escHtml(cur.line2)}</p>` : ''}
                ${cur.city ? `<p>${escHtml(cur.city)}</p>` : ''}
                ${cur.state ? `<p>${escHtml(cur.state)}</p>` : ''}
            </div>` : '<p class="text-gray-500 text-sm">No address added</p>';

        const permAddrHtml = (perm && (perm.line1 || perm.line2 || perm.city || perm.state)) ?
            `<div class="text-gray-700 text-sm space-y-1">
                ${perm.line1 ? `<p>${escHtml(perm.line1)}</p>` : ''}
                ${perm.line2 ? `<p>${escHtml(perm.line2)}</p>` : ''}
                ${perm.city ? `<p>${escHtml(perm.city)}</p>` : ''}
                ${perm.state ? `<p>${escHtml(perm.state)}</p>` : ''}
            </div>` : '<p class="text-gray-500 text-sm">No address added</p>';

        const createdAt = escHtml(user.created_at || '');
        const updatedAt = escHtml(user.updated_at || '');

        const modalHtml = `
            <div class="space-y-6">
                <div class="flex items-center gap-6 pb-6 border-b border-gray-200">
                    <img src="${escHtml(profilePic || avatarUrl)}" alt="${escHtml(user.name || '')}" class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-lg">
                    <div>
                        <h4 class="text-2xl font-bold text-gray-800">${escHtml(user.name || '')}</h4>
                        <p class="text-gray-600">${escHtml(user.email || '')}</p>
                        ${dobLine}
                        ${adminBadge}
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h5 class="text-lg font-semibold text-gray-800 mb-3">Qualifications</h5>
                        ${qualHtml}
                    </div>

                    <div>
                        <h5 class="text-lg font-semibold text-gray-800 mb-3">Experiences</h5>
                        ${expHtml}
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6 border-t border-gray-200">
                    <div>
                        <h5 class="text-lg font-semibold text-gray-800 mb-3">Current Address</h5>
                        ${curAddrHtml}
                    </div>

                    <div>
                        <h5 class="text-lg font-semibold text-gray-800 mb-3">Permanent Address</h5>
                        ${permAddrHtml}
                    </div>
                </div>

                <div class="pt-6 border-t border-gray-200 text-sm text-gray-500">
                    <p>Registered: ${createdAt}</p>
                    <p>Last Updated: ${updatedAt}</p>
                </div>

                <div class="pt-4 flex justify-end gap-3">
                    <button id="adminDeleteUserBtn" data-user-id="${escHtml(user.id)}" class="px-4 py-2 bg-red-500 text-white rounded">Delete User</button>
                    <button id="closeUserModalBtn" class="px-4 py-2 bg-gray-200 rounded">Close</button>
                </div>
            </div>
        `;
        $('#modalContent').html(modalHtml);
    }

    // Global function used by inline onclick() calls in blade (deleteUser(...))
    window.deleteUser = function (userId, userName) {
        // Keep backward compatibility with inline onclick usage.
        if (!userId) return;
        if (!confirm(`Are you sure you want to delete ${userName}? This action cannot be undone.`)) return;

        $.ajax({
            url: '/admin/users/' + userId,
            method: 'POST', // use POST + _method for Laravel
            data: { _method: 'DELETE' },
            dataType: 'json',
            success: function (res) {
                if (res && (res.success === true || res.status === 'success')) {
                    // remove row if exists
                    $('#user-row-' + userId).fadeOut(200, function () { $(this).remove(); });

                    showToast(res.message || 'User deleted');

                    // If the table has no rows left, reload page to refresh pagination UI
                    setTimeout(function () {
                        const rows = $('tbody tr').not(':hidden').length;
                        if (!rows) location.reload();
                    }, 600);
                } else {
                    const msg = (res && res.message) ? res.message : 'Failed to delete user';
                    showToast(msg, true);
                }
            },
            error: function (xhr) {
                let msg = 'Error deleting user';
                if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                showToast(msg, true);
            }
        });
    };

    // Delegated delete button inside modal (when admin deletes from modal view)
    $(document).on('click', '#adminDeleteUserBtn', function (e) {
        e.preventDefault();
        const userId = $(this).data('user-id');
        const userName = $('#modalContent').find('h4').first().text() || '';
        if (!userId) return;
        if (!confirm(`Are you sure you want to delete ${userName}? This action cannot be undone.`)) return;

        $.ajax({
            url: '/admin/users/' + userId,
            method: 'POST',
            data: { _method: 'DELETE' },
            dataType: 'json',
            success: function (res) {
                if (res && (res.success === true || res.status === 'success')) {
                    $('#user-row-' + userId).fadeOut(200, function () { $(this).remove(); });
                    showToast(res.message || 'User deleted');
                    closeModal();
                    setTimeout(function () {
                        const rows = $('tbody tr').not(':hidden').length;
                        if (!rows) location.reload();
                    }, 600);
                } else {
                    showToast((res && res.message) ? res.message : 'Failed to delete user', true);
                }
            },
            error: function (xhr) {
                let msg = 'Error deleting user';
                if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                showToast(msg, true);
            }
        });
    });

    // Close modal: close button inside modal
    $(document).on('click', '#closeUserModalBtn', function (e) {
        e.preventDefault();
        closeModal();
    });

    // Close modal when clicking outside modal content
    $(document).on('click', '#userModal', function (e) {
        if (e.target === this) closeModal();
    });

    window.closeModal = function () {
        $('#userModal').addClass('hidden');
        $('#modalContent').empty();
    }

});