<!-- Left Sidebar -->
<div class="sidebar  d-flex flex-column align-items-start gap-0 pt-3"
    style="width: 290px; height: 100vh; position: fixed; top: 0; left: 0;; overflow-y: auto;">

    <img src="{{ asset('images/logo.jpg') }}" width="150px" alt="" class="ms-4">

    <ul class="mt-3 w-100 px-4">
      <div class="form-group d-flex align-items-center search-bar mb-3 position-relative">
    <i class="ti ti-search opacity-75 me-2"></i>
    <input type="search" class="form-control fs-12" id="searchInput" placeholder="Search">
    <ul id="searchSuggestions" class="list-group position-absolute w-100" style="top: 100%; z-index: 1000;"></ul>
</div>


        <li><a href="{{ url('/') }}"><i class="ti ti-home me-2"></i>For You</a></li>
        <li><a href="{{ url('explore') }}"><i class="ti ti-brand-safari me-2"></i>Explore</a></li>
        <li><a href="{{ url('following') }}"><i class="ti ti-user-plus me-2"></i>Following</a></li>
        <li id="uploadMenu">
            <a href="#"id="uploadTrigger"> <i class="ti ti-library-plus me-2 "></i> Upload </a>
        </li>


        <li id="logoutBtn"><i class="ti ti-logout me-2"></i>Logout</li>



        <li id="loginButton">
            <div class="btn openAuth btn-tiktok my-3 login-btn">
                Log in
            </div>
        </li>

    </ul>

    <h6 class="block-heading px-4">Suggested Accounts</h6>
    <ul class="mt-3 px-4">
        <li>

            @foreach ($creators as $c)
              <a href="{{url('profile/'.$c->id)}}" class="text-decoration-none">  <div class="d-flex flex-row align-items-center mb-3">
                    <div class="img-section">
                        <img src="{{ asset('images/' . $c->profile) }}" width="50px" height="50px"
                            class="rounded-circle" alt="Profile">
                    </div>
                    <div class=" d-flex flex-start flex-column ms-2">
                        <span>{{ $c->username }}</span>
                        <small class="opacity-50">{{ $c->name }}</small>
                    </div>
                </div>
                </a>
            @endforeach
        </li>
    </ul>
</div>
@include('pages.partial.upload-modal')
@include('pages.partial.login-signup')

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const uploadMenu = document.getElementById("uploadMenu");
        const user = JSON.parse(localStorage.getItem("user"));
        const token = localStorage.getItem("token");

        if (!token || !user || user.role !== "creator") {
            uploadMenu.style.display = "none";
        } else {
            uploadMenu.style.display = "block";
        }
    });
</script>


<script>
    document.getElementById('uploadTrigger').addEventListener('click', function(e) {
        e.preventDefault();
        var myModal = new bootstrap.Modal(document.getElementById('uploadModal'));
        myModal.show();
    });
</script>


<script>
    $(".openAuth").click(function() {
        $("#authOverlay").fadeIn().css("display", "flex"); // flex keeps it centered
    });

    // Close overlay on cross click
    $("#closeAuth").click(function() {
        $("#authOverlay").fadeOut();
    });



    $(document).ready(function() {
        const token = localStorage.getItem('token');

        if (token) {
            // User is logged in
            $('#logoutBtn').removeClass('d-none');
            $('#loginButton').addClass('d-none');
        } else {
            // Guest user
            $('#logoutBtn').addClass('d-none');
            $('#loginButton').removeClass('d-none');
        }

        // Logout handler
        $('#logoutBtn').click(async function() {
            try {
                const res = await $.ajax({
                    url: '/api/logout',
                    type: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token
                    }
                });

                if (res.success) {
                    localStorage.removeItem('token'); // remove token
                    alert(res.message);
                    location.reload(); // reload page
                } else {
                    alert(res.message || 'Logout failed');
                }
            } catch (err) {
                console.error(err);
                alert('Something went wrong.');
            }
        });
    });

$(function() {
    const $searchInput = $('#searchInput');
    const $suggestions = $('#searchSuggestions');
    let searchTimeout;

    $searchInput.on('input', function() {
        const query = $(this).val().trim();

        clearTimeout(searchTimeout);

        if (!query) {
            $suggestions.empty().hide();
            return;
        }

        searchTimeout = setTimeout(async () => {
            try {
                const res = await $.getJSON(`/api/videos/search?q=${encodeURIComponent(query)}`);

                $suggestions.empty();

                if (res.length === 0) {
                    $suggestions.hide();
                    return;
                }

                res.forEach(video => {
                    const li = $(`<li class="list-group-item list-group-item-action">${video.title}</li>`);
                    li.css('cursor', 'pointer');
                   li.on('click', function() {
    const title = video.title;
    window.location.href = `/search-feed?query=${encodeURIComponent(title)}`;
});
                    $suggestions.append(li);
                });

                $suggestions.show();
            } catch(e) {
                console.error(e);
            }
        }, 300);
    });

    // hide suggestions when clicking outside
    $(document).click(function(e) {
        if (!$(e.target).closest('.search-bar').length) {
            $suggestions.hide();
        }
    });
});

</script>
