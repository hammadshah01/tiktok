@extends('layout.master')

@section('content')
<div class="content-section">
    <div class="d-flex">
        @include('layout.inc.sidebar')

        <div class="flex-grow-1">
            <!-- Feed Grid -->
            <div class="feed-container mt-4 px-3"
                 style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 16px;"
                 id="videoFeed">
                <!-- Videos will load dynamically -->
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(async function () {
    const token = localStorage.getItem('token'); // stored from your login flow
    const $feed = $("#videoFeed");

    // 1) Fetch random videos (works for public; passes token if present)
    let videos = [];
    try {
        videos = await $.ajax({
            url: '/api/videos/random',
            type: 'GET',
            headers: token ? { 'Authorization': 'Bearer ' + token } : {}
        });
    } catch (e) {
        console.error('Failed to load videos', e);
    }

    // 2) Render cards
    $feed.empty();
videos.forEach(v => {
    const likeClass = v.is_liked ? 'text-danger' : '';
    const card = `
        <div class="video-card position-relative mb-3"
             style="width: 100%; border-radius: 10px; background: #000; overflow: hidden; cursor:pointer;"
             data-id="${v.id}"
             data-title="${v.title}">

            <div style="width: 100%; height: 400px; overflow: hidden; border-radius: 10px;">
                <video class="video-feed w-100 h-100" muted loop preload="metadata" style="object-fit: cover;">
                    <source src="${v.url}" type="video/mp4">
                </video>

                <div class="like-box position-absolute d-flex flex-column align-items-center text-white"
                     style="bottom: 70px; right: 10px; cursor: pointer;">
                    <i class="fa-solid fa-heart fs-3 mb-1 like-btn ${likeClass}"></i>
                    <span class="like-count">${v.likes_count ?? 0}</span>
                </div>
            </div>

            <div class="d-flex flex-row align-items-center py-2">
                <img src="${v.profile}" width="30" height="30" class="rounded-circle" alt="Profile">
                <div class="d-flex flex-column ms-2">
                    <span>${v.username}</span>
                    <small class="text-white opacity-75 text-truncate" style="max-width: 180px;">${v.title ?? ''}</small>
                </div>
            </div>
        </div>
    `;
    $feed.append(card);
});


    // 3) Hover play behavior
    $feed.on('mouseenter', '.video-feed', function(){ this.play(); });
    $feed.on('mouseleave', '.video-feed', function(){
        this.pause();
        this.currentTime = 0;
    });
    $feed.on('click', '.video-card', function(e) {
    // Prevent triggering the click when clicking like button
    if($(e.target).hasClass('like-btn')) return;

    const videoId = $(this).data('id');
    const videoTitle = $(this).data('title');

    // Redirect to search page with video title as query
    window.location.href = `/search-feed?query=${encodeURIComponent(videoTitle)}`;
});

    // 4) Like toggle
    $feed.on('click', '.like-btn', async function() {
        const $btn   = $(this);
        const $card  = $btn.closest('.video-card');
        const $count = $card.find('.like-count');
        const id     = $card.data('id');

        if (!token) {
            alert('Please login to like videos.');
            return;
        }

        try {
            const res = await $.ajax({
                url: `/api/videos/${id}/like`,
                type: 'POST',
                headers: { 'Authorization': 'Bearer ' + token }
            });

            if (res.success) {
                $btn.toggleClass('text-danger', res.liked);
                $count.text(res.likes_count);
            } else {
                alert('Failed to toggle like.');
            }
        } catch (e) {
            console.error('Like error:', e);
            alert('Error toggling like.');
        }
    });
});
</script>
@endsection
