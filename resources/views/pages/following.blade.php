@extends('layout.master')
@section('content')
<div class="content-section">
    <div class="d-flex">
        {{-- Sidebar --}}
        @include('layout.inc.sidebar')

        {{-- Right Section --}}
        <div class="flex-grow-1 p-3" style="overflow-x:hidden;">
            <h3 class="mb-4">Following</h3>

            <!-- Following Users List -->
            <ul id="following-list" class="list-unstyled"></ul>
        </div>

        {{-- Login/Signup --}}

    </div>
</div>

<script>
$(document).ready(async function () {
    const token = localStorage.getItem('token');
    try {
        const users = await $.ajax({
            url: '/api/users/following',
            type: 'GET',
            headers: { 'Authorization': 'Bearer ' + token }
        });

        let html = '';
        users.forEach(user => {
            html += `
                <li class="mb-3">
                    <div class="d-flex justify-content-between align-items-center p-2 text-white">
                        <!-- Left user info -->
                        <div class="d-flex flex-row align-items-center">
                            <div class="img-section">
                                <img src="${user.profile}" width="50" height="50"
                                     class="rounded-circle" alt="Profile">
                            </div>
                            <div class="content-section d-flex flex-column ms-2">
                                <span>${user.username}</span>
                                <small class="opacity-50">Following</small>
                            </div>
                        </div>

                        <!-- Follow/Unfollow button -->
                        <div>
                            <button class="btn btn-outline-danger px-3 btn-sm follow-btn"
                                data-id="${user.id}">
                                ${user.is_following ? 'Following' : 'Follow'}
                            </button>
                        </div>
                    </div>
                </li>`;
        });
        $('#following-list').html(html);

        // Toggle follow/unfollow
        $(document).on('click', '.follow-btn', async function () {
            const btn = $(this);
            const userId = btn.data('id');
            try {
                await $.ajax({
                    url: `/api/users/${userId}/follow`,
                    type: 'POST',
                    headers: { 'Authorization': 'Bearer ' + token }
                });

                // Toggle button text
                if (btn.text().trim() === 'Following') {
                    btn.text('Follow');
                    btn.removeClass('btn-outline-danger').addClass('btn-danger');
                } else {
                    btn.text('Following');
                    btn.removeClass('btn-danger').addClass('btn-outline-danger');
                }
            } catch (err) {
                console.error(err);
                alert('Something went wrong');
            }
        });

    } catch (err) {
        console.error(err);
    }
});
</script>
@endsection
