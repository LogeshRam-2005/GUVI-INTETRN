$(document).ready(function() {
    // Login form submit
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();
        var email = $('#loginEmail').val();
        var password = $('#loginPassword').val();
        $.ajax({
            url: 'php/login.php',
            type: 'POST',
            data: { email: email, password: password },
            success: function(response) {
                var data = JSON.parse(response);
                if (data.success) {
                    localStorage.setItem('session_id', data.session_id);
                    window.location.href = 'dashboard.html';
                } else {
                    alert(data.message);
                }
            }
        });
    });

    // Register form submit
    $('#registerForm').on('submit', function(e) {
        e.preventDefault();
        var username = $('#registerUsername').val();
        var email = $('#registerEmail').val();
        var password = $('#registerPassword').val();
        var confirmPassword = $('#registerConfirmPassword').val();
        if (password !== confirmPassword) {
            alert('Passwords do not match');
            return;
        }
        $.ajax({
            url: 'php/register.php',
            type: 'POST',
            data: { username: username, email: email, password: password },
            success: function(response) {
                var data = JSON.parse(response);
                if (data.success) {
                    alert('Registration successful. Please login.');
                    $('#register-tab').removeClass('active');
                    $('#login-tab').addClass('active').tab('show');
                } else {
                    alert(data.message);
                }
            }
        });
    });

    // On dashboard load
    if (window.location.pathname.includes('dashboard.html')) {
        var session_id = localStorage.getItem('session_id');
        if (!session_id) {
            window.location.href = 'index.html';
        } else {
            $.ajax({
                url: 'php/profile.php',
                type: 'GET',
                data: { session_id: session_id },
                success: function(response) {
                    var data = JSON.parse(response);
                    if (data.success) {
                        // Load profile form
                        var profileHtml = `
                            <form id="profileForm">
                                <div class="mb-3">
                                    <label for="fullName" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="fullName" value="${data.profile.full_name || ''}">
                                </div>
                                <div class="mb-3">
                                    <label for="bio" class="form-label">Bio</label>
                                    <textarea class="form-control" id="bio">${data.profile.bio || ''}</textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Update Profile</button>
                            </form>
                        `;
                        $('#profileSection').html(profileHtml);
                    } else {
                        alert(data.message);
                        localStorage.removeItem('session_id');
                        window.location.href = 'index.html';
                    }
                }
            });
        }
    }

    // Profile form submit (dynamic)
    $(document).on('submit', '#profileForm', function(e) {
        e.preventDefault();
        var session_id = localStorage.getItem('session_id');
        var full_name = $('#fullName').val();
        var bio = $('#bio').val();
        $.ajax({
            url: 'php/profile.php',
            type: 'POST',
            data: { session_id: session_id, full_name: full_name, bio: bio },
            success: function(response) {
                var data = JSON.parse(response);
                if (data.success) {
                    alert('Profile updated');
                } else {
                    alert(data.message);
                }
            }
        });
    });

    // Logout
    $('#logoutBtn').on('click', function() {
        var session_id = localStorage.getItem('session_id');
        $.ajax({
            url: 'php/logout.php',
            type: 'POST',
            data: { session_id: session_id },
            success: function(response) {
                var data = JSON.parse(response);
                if (data.success) {
                    localStorage.removeItem('session_id');
                    window.location.href = 'index.html';
                } else {
                    alert(data.message);
                }
            }
        });
    });
});