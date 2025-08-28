@extends('layout.master')
@section('content')
    <div class="content-section">
        <div class="d-flex">
            @include('layout.inc.sidebar')

            <!-- Main Video Area -->
            <div class="video-container mt-5" id="videoContainer">
                <video id="currentVideo" src="" controls autoplay muted
                    loop></video>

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

            <!-- Navigation Buttons -->
            <div class="d-flex justify-content-center flex-column align-items-center pe-3" style="height: 90vh;">
                <button class="btn btn-arrow" id="prevVideo"><i class="ti ti-chevron-up"></i></button>
                <button class="btn btn-arrow" id="nextVideo"><i class="ti ti-chevron-down"></i></button>
            </div>
        </div>
    </div>

    <!-- Comment Offcanvas -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="commentOffcanvas">
        <div class="offcanvas-header  bg-black">
            <h5 class="offcanvas-title text-white">Comments</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body bg-black  d-flex flex-column">
            <div id="commentList" class="flex-grow-1 overflow-auto mb-3"></div>
            <div class="input-group">
                <input type="text" class="form-control" id="newComment" placeholder="Add a comment...">
                <button class="btn btn-danger rounded-0" id="addCommentBtn">Post</button>
            </div>
        </div>
    </div>

    <script>
        $(function() {
            let videos = [],
                currentIndex = 0;

            const $videoEl = $('#currentVideo'),
                $likeBtn = $('.likeBtn'),
                $bookBtn = $('.bookBtn'),
                $shareBtn = $('.shareBtn'),
                $likeCount = $('.like_count'),
                $bookCount = $('.book_count'),
                $commentCount = $('.comment_count'),
                $shareCount = $('.share_count'),
                $username = $('#username'),
                $vidTitle = $('#vid_title'),
                $vidTags = $('#vid_tags'),
                $avatar = $('#avatar_profile'),
                $commentList = $('#commentList'),
                $newComment = $('#newComment');
            var $followBtn = $('#follow-btn');

            async function loadVideos() {
                try {
                    const token = localStorage.getItem('token');
                    const res = await $.ajax({
                        url: '/api/videos/random',
                        type: 'GET',
                        headers: {
                            'Authorization': 'Bearer ' + token
                        }
                    });

                    if (res.length) {
                        videos = res;
                        showVideo(currentIndex);
                    }
                } catch (e) {
                    console.error(e);
                }
            }

            function showVideo(idx) {
                const video = videos[idx];
                if (!video) return;

                // Reset toggle classes
                $likeBtn.removeClass('text-danger');
                $bookBtn.removeClass('text');
                // Use blue for shared if needed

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
                console.log(video.is_following)
                if (video.is_following) {
                    $followBtn.text('✓').removeClass('bg-danger').addClass('bg-success');
                } else {
                    $followBtn.text('+').removeClass('bg-success').addClass('bg-danger');
                }

                $likeBtn.data('video-id', video.id).toggleClass('text-danger', video.liked);
                $bookBtn.data('video-id', video.id).toggleClass('text', video.bookmarked);
                $shareBtn.data('video-id', video.id).toggleClass('text', video.shared ?? false);

                // Load comments
                loadComments(video.id);
            }

            $('#nextVideo').click(() => {
                currentIndex = (currentIndex + 1) % videos.length;
                showVideo(currentIndex);
            });
            $('#prevVideo').click(() => {
                currentIndex = (currentIndex - 1 + videos.length) % videos.length;
                showVideo(currentIndex);
            });

            // Like toggle
            $likeBtn.click(async function() {
                const videoId = $(this).data('video-id'),
                    token = localStorage.getItem('token');
                if (!token) return alert('Login required!');
                try {
                    const res = await $.ajax({
                        url: `/api/videos/${videoId}/like`,
                        type: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + token
                        }
                    });
                    if (res.success) {
                        $likeCount.text(res.likes_count);
                        $(this).toggleClass('text-danger', res.liked);
                    }
                } catch (e) {
                    console.error(e);
                }
            });

            // Bookmark toggle
            $bookBtn.click(async function() {
                const videoId = $(this).data('video-id'),
                    token = localStorage.getItem('token');
                if (!token) return alert('Login required!');
                try {
                    const res = await $.ajax({
                        url: `/api/videos/${videoId}/bookmark`,
                        type: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + token
                        }
                    });
                    if (res.success) {
                        $bookCount.text(res.bookmarks_count);
                        $(this).toggleClass('text', res.bookmarked);
                    }
                } catch (e) {
                    console.error(e);
                }
            });

            // Share functionality
            $shareBtn.click(async function() {
                const videoId = $(this).data('video-id'),
                    token = localStorage.getItem('token');
                if (!token) return alert('Login required!');
                try {
                    const res = await $.ajax({
                        url: `/api/videos/${videoId}/share`,
                        type: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + token
                        }
                    });
                    if (res.success) {
                        $shareCount.text(res.shares_count);
                        $(this).toggleClass('text', true); // visually show shared
                    }
                } catch (e) {
                    console.error(e);
                }
            });

            // Comments
            async function loadComments(videoId) {
                try {
                    const baseUrl = "{{ asset('images') }}";
                    const res = await $.getJSON(`/api/videos/${videoId}/comments`);
                    $commentList.empty();
                    res.forEach(c => {
                        const profileImg = c.user.profile ? `${baseUrl}/${c.user.profile}` :
                            `${baseUrl}/user1.png`;
                        const html = `<div class="d-flex align-items-start mb-2">
                                <img src="${profileImg}" class="rounded-circle me-2" width="40" height="40">
                                <div>
                                    <b class=" text-white">${c.user.username}</b>
                                    <p class="mb-0 text-white">${c.comment}</p>
                                    <small class="comment-like text-white opacity-75" data-comment-id="${c.id}" style="cursor:pointer;">
                                        ❤️ ${c.likes ?? 0}
                                    </small>
                                </div>
                            </div>`;
                        $commentList.append(html);
                    });
                } catch (e) {
                    console.error(e);
                }
            }

            $('#addCommentBtn').click(async function() {
                const text = $newComment.val().trim();
                if (!text) return;
                const videoId = $likeBtn.data('video-id');
                const token = localStorage.getItem('token');
                if (!token) return alert('Login required!');
                try {
                    const res = await $.ajax({
                        url: `/api/videos/${videoId}/comment`,
                        type: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + token
                        },
                        data: {
                            comment: text
                        }
                    });
                    if (res.success) {
                        $newComment.val('');
                        loadComments(videoId);
                        $commentCount.text(res.comments_count);
                    }
                } catch (e) {
                    console.error(e);
                }
            });

            $commentList.on('click', '.comment-like', async function() {
                const commentId = $(this).data('comment-id'),
                    token = localStorage.getItem('token');
                if (!token) return alert('Login required!');
                try {
                    const res = await $.ajax({
                        url: `/api/comments/${commentId}/like`,
                        type: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + token
                        }
                    });
                    if (res.success) {
                        $(this).text(`❤️ ${res.likes_count}`);
                    }
                } catch (e) {
                    console.error(e);
                }
            });




            $followBtn.click(async function() {

                const pubid = $(this).data('pubid'); // publisher ID of current video
                const token = localStorage.getItem('token');
                if (!token) return alert('Login required!');

                try {
                    const res = await $.ajax({
                        url: `/api/users/${pubid}/follow`,
                        type: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + token
                        }
                    });

                    if (res.success) {

                        // Toggle the button icon
                        if (res.following) {


                            $followBtn.text('✓'); // show tick

                        } else {
                            $followBtn.text('+'); // revert to plus

                        }
                    }
                } catch (e) {
                    console.error(e);
                }
            });
            loadVideos();
        });
    </script>
@endsection
