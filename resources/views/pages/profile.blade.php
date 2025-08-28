@extends('layout.master')
@section('content')
    <div class="content-section">
        <div class="d-flex">
            {{-- Sidebar --}}
            @include('layout.inc.sidebar')

            {{-- Profile Main --}}
            <div class="flex-grow-1 p-3">

                {{-- Creator Info --}}
                <div class="creator-top d-flex align-items-center mb-4 p-3 bg-dark rounded-3">
                    <img src="{{ $user->profile ? asset('images/' . $user->profile) : asset('images/default.png') }}"
                        width="100" height="100" class="rounded-circle me-3" alt="Profile">

                    <div class="d-flex flex-column justify-content-center">
                        <h4 class="text-white mb-1">{{ '@' . $user->username }}</h4>
                        <p class="text-white-50 mb-1">{{ $user->bio ?? 'No bio yet.' }}</p>
                        <div class="d-flex gap-3">
                            <span class="text-white">{{ $user->followers_count ?? 0 }} Followers</span>
                            <span class="text-white">{{ $user->following_count ?? 0 }} Following</span>
                        </div>
                    </div>

                    <div class="ms-auto">
                        <button id="followBtn" class="btn {{ $is_following ? 'btn-success' : 'btn-danger' }}">
                            {{ $is_following ? 'Following' : 'Follow' }}
                        </button>
                    </div>
                </div>

                {{-- Creator Videos --}}
                <h5 class="text-white mb-3">Videos by {{ '@' . $user->username }}</h5>
                <div class="video-grid"
                    style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 16px;">
                    @foreach ($videos as $video)
                        <a href="{{ url('search-feed/?query='.$video->title) }}">

                            <div class="video-card position-relative mb-3 bg-black rounded-3 overflow-hidden"
                                style="width: 250px; height: 450px;">
                                <video class="w-100 h-100" muted loop preload="metadata" style="object-fit: cover;">
                                    <source src="{{ asset('storage/' . $video->video) }}" type="video/mp4">
                                </video>
                                <div class="p-2 text-white d-flex justify-content-between align-items-center"
                                    style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.5);">
                                    <span>{{ $video->title }}</span>
                                    <span>❤️ {{ $video->likes_count ?? 0 }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>


            </div>
        </div>
    </div>

    <script>
        $(function() {
            // Play video on hover
            $(".video-card video").hover(function() {
                this.play();
            }, function() {
                this.pause();
                this.currentTime = 0;
            });

            // Follow toggle
            $('#followBtn').click(async function() {
                const userId = "{{ $user->id }}";
                const token = localStorage.getItem('token');
                if (!token) return alert('Login required!');
                try {
                    const res = await $.ajax({
                        url: `/api/users/${userId}/follow`,
                        type: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + token
                        }
                    });
                    if (res.success) {
                        if (res.following) {
                            $('#followBtn').text('Following').removeClass('btn-danger').addClass(
                                'btn-success');
                        } else {
                            $('#followBtn').text('Follow').removeClass('btn-success').addClass(
                                'btn-danger');
                        }
                    }
                } catch (e) {
                    console.error(e);
                }
            });
        });
    </script>
@endsection
