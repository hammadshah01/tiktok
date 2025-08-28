@extends('layout.master')
@section('content')
<div class="content-section">
    <div class="d-flex">
        @include('layout.inc.sidebar')

        <div class="video-container mt-5" id="videoContainer">
            <video id="currentVideo" controls autoplay muted loop></video>

            <!-- Right Actions -->
            <div class="video-actions">
                <div class="position-relative">
                    <img id="avatar_profile" src="{{ asset('images/user1.png') }}" width="50" height="50"
                        class="rounded-circle" alt="Profile">
                    <span id="follow-btn"
                        class="position-absolute bottom-0 start-0 end-0 bg-danger text-white rounded-circle d-flex justify-content-center align-items-center"
                        style="width:18px; height:18px; z-index:100; font-size:12px; cursor:pointer;">+</span>
                </div>

                <div class="d-flex flex-column align-items-center gap-3">
                    <div class="d-flex flex-column align-items-center gap-1">
                        <i class="fa-solid fa-heart likeBtn" style="cursor:pointer;"></i>
                        <span class="like_count">0</span>
                    </div>
                    <div class="d-flex flex-column align-items-center gap-1">
                        <i class="fa-solid fa-comment-dots commentBtn" data-bs-toggle="offcanvas"
                            data-bs-target="#commentOffcanvas" style="cursor:pointer;"></i>
                        <span class="comment_count">0</span>
                    </div>
                    <div class="d-flex flex-column align-items-center gap-1">
                        <i class="fa-solid fa-bookmark bookBtn" style="cursor:pointer;"></i>
                        <span class="book_count">0</span>
                    </div>
                    <div class="d-flex flex-column align-items-center gap-1">
                        <i class="fa-solid fa-share shareBtn" style="cursor:pointer;"></i>
                        <span class="share_count">0</span>
                    </div>
                </div>
            </div>

            <!-- Video Info -->
            <div class="video-info">
                <h6 id="username">@username</h6>
                <p id="vid_title">Title Here</p>
                <p id="vid_tags">#tags_here</p>
            </div>
        </div>

        <div class="d-flex justify-content-center flex-column align-items-center pe-3" style="height: 90vh;">
            <button class="btn btn-arrow" id="prevVideo"><i class="ti ti-chevron-up"></i></button>
            <button class="btn btn-arrow" id="nextVideo"><i class="ti ti-chevron-down"></i></button>
        </div>
    </div>
</div>

<script>
$(function() {
    let videos = [], currentIndex = 0;
    const query = "{{ $query }}";
    const $videoEl = $('#currentVideo');
    const $likeBtn = $('.likeBtn'), $bookBtn = $('.bookBtn'), $shareBtn = $('.shareBtn');
    const $likeCount = $('.like_count'), $bookCount = $('.book_count'), $commentCount = $('.comment_count'), $shareCount = $('.share_count');
    const $username = $('#username'), $vidTitle = $('#vid_title'), $vidTags = $('#vid_tags'), $avatar = $('#avatar_profile');
    const $followBtn = $('#follow-btn');

    async function loadVideos() {
        try {
            const token = localStorage.getItem('token');
            const res = await $.ajax({
                url: `/api/videos/search?q=${encodeURIComponent(query)}`,
                type: 'GET',
                headers: { 'Authorization': 'Bearer ' + token }
            });
            if(res.length) { videos = res; showVideo(currentIndex); }
        } catch(e) { console.error(e); }
    }

    function showVideo(idx){
        const video = videos[idx];
        if(!video) return;
        $videoEl.attr('src', video.url)[0].play();
        $likeCount.text(video.likes_count ?? 0);
        $bookCount.text(video.books_count ?? 0);
        $commentCount.text(video.comments_count ?? 0);
        $shareCount.text(video.shares_count ?? 0);
        $username.text(video.username ?? '@unknown');
        $vidTitle.text(video.title ?? '');
        $vidTags.text(video.tags ?? '');
        $avatar.attr('src', video.profile ?? "{{ asset('images/user1.png') }}");
        $followBtn.data('pubid', video.pubid);
        if(video.is_following){ $followBtn.text('✓').removeClass('bg-danger').addClass('bg-success'); }
        else{ $followBtn.text('+').removeClass('bg-success').addClass('bg-danger'); }
    }

    $('#nextVideo').click(()=>{ currentIndex = (currentIndex+1)%videos.length; showVideo(currentIndex); });
    $('#prevVideo').click(()=>{ currentIndex = (currentIndex-1+videos.length)%videos.length; showVideo(currentIndex); });

    loadVideos();
});
</script>
@endsection
