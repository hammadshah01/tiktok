<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content rounded-3 p-4">

      <!-- Header -->
      <div class="modal-header border-0">
        <div>
          <h5 class="modal-title text-dark fw-bold">Upload Video</h5>
          <span class="text-dark opacity-75 fs-14">Post a video to your account</span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Body -->
      <div class="modal-body">
        <!-- Success message (initially hidden) -->
        <div id="uploadSuccess" class="text-center d-none">
            <img src="https://i.gifer.com/7efs.gif" alt="Success" class="mb-3" style="width:100px;">
            <h5 class="text-dark">Video uploaded successfully!</h5>
            <p class="text-muted">Closing in <span id="countdown">3</span> seconds...</p>
        </div>

        <!-- Main content (initially visible) -->
        <div id="uploadContent">
          <div class="row">
            <!-- Upload Section -->
            <div class="col-md-5 d-flex flex-column justify-content-center align-items-center border-2 border-secondary border-dashed rounded p-4 text-center position-relative"
                 style="min-height: 350px;">

              <i class="bi bi-cloud-upload fs-1 text-dark mb-3"></i>
              <h6 class="fw-bold text-dark">Select video to upload</h6>
              <p class="text-muted small mb-3">Or drag and drop a video file</p>

              <input type="file" class="d-none" id="videoInput" accept="video/*">
              <button class="btn btn-tiktok rounded-0 px-4" onclick="document.getElementById('videoInput').click();">Select file</button>

              <!-- Video Preview -->
              <video id="videoPreview" class="d-none mt-3 w-100 rounded shadow" controls></video>

              <!-- Progress Bar -->
              <div class="progress mt-3 w-100 d-none" id="uploadProgressContainer">
                <div id="uploadProgress" class="progress-bar progress-bar-striped progress-bar-animated bg-danger" role="progressbar" style="width: 0%">0%</div>
              </div>
            </div>

            <!-- Details Section -->
            <div class="col-md-7 ps-4">
              <form id="uploadForm">
                <div class="mb-3">
                  <label class="form-label fs-12 fw-500 mb-0 text-dark">Title</label>
                  <input type="text" class="form-control rounded-0" name="title" placeholder="Enter video title" required>
                </div>

                <div class="mb-3">
                  <label class="form-label fs-12 fw-500 mb-0 text-dark">Publisher</label>
                  <input type="text" class="form-control rounded-0" name="publisher" placeholder="Publisher name" required>
                </div>

                <div class="mb-3">
                  <label class="form-label fs-12 fw-500 mb-0 text-dark">Producer</label>
                  <input type="text" class="form-control rounded-0" name="producer" placeholder="Producer name" required>
                </div>

                <div class="mb-3">
                  <label class="form-label fs-12 fw-500 mb-0 text-dark">Genre</label>
                  <select class="form-control rounded-0" name="genre" required>
                    <option value="">Select Genre</option>
                    <option value="comedy">Comedy</option>
                    <option value="horror">Horror</option>
                    <option value="drama">Drama</option>
                    <option value="action">Action</option>
                    <option value="romance">Romance</option>
                  </select>
                </div>

                <div class="mb-3">
                  <label class="form-label fs-12 fw-500 mb-0 text-dark">Age Rating</label>
                  <select class="form-control rounded-0" name="pg" required>
                    <option value="PG">PG</option>
                    <option value="13+">13+</option>
                    <option value="16+">16+</option>
                    <option value="18+">18+</option>
                  </select>
                </div>

                <div class="mb-3">
                  <label class="form-label fs-12 fw-500 mb-0 text-dark">Tags</label>
                  <input type="text" class="form-control rounded-0" name="tags" placeholder="e.g. #funny, #music, #viral">
                </div>

                <div class="d-flex justify-content-end gap-2">
                  <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" class="btn btn-tiktok rounded-0" id="uploadBtn">Post</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<script>
let selectedFile = null;
let countdownInterval;

// Video preview
document.getElementById('videoInput').addEventListener('change', function(e) {
    selectedFile = e.target.files[0];
    if (selectedFile) {
        const preview = document.getElementById('videoPreview');
        preview.src = URL.createObjectURL(selectedFile);
        preview.classList.remove('d-none');
    }
});

// Handle form submit
document.getElementById('uploadForm').addEventListener('submit', function(e) {
    e.preventDefault();

    // Clear previous errors
    $('.error-msg').remove();

    if (!selectedFile) {
        alert("Please select a video file!");
        return;
    }

    const formData = new FormData(this);
    formData.append("video", selectedFile);

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "{{ url('api/videos-store') }}", true);
    xhr.setRequestHeader("Authorization", "Bearer " + localStorage.getItem("token"));

    // Progress bar
    const progressBar = document.getElementById('uploadProgress');
    const container = document.getElementById('uploadProgressContainer');
    container.classList.remove('d-none');

    xhr.upload.addEventListener("progress", function(e) {
        if (e.lengthComputable) {
            let percent = Math.round((e.loaded / e.total) * 100);
            progressBar.style.width = percent + "%";
            progressBar.innerText = percent + "%";
        }
    });

    xhr.onload = function() {
        container.classList.add('d-none'); // hide progress bar
        if (xhr.status === 200) {
            // Hide all upload content and show success animation
            document.getElementById('uploadContent').style.display = 'none';
            document.getElementById('uploadSuccess').classList.remove('d-none');

            // Update modal header
            document.querySelector('.modal-header h5').textContent = "Upload Complete";
            document.querySelector('.modal-header span').textContent = "Your video was successfully uploaded";

            // Start countdown and close modal after 3 seconds
            let seconds = 3;
            countdownInterval = setInterval(function() {
                document.getElementById('countdown').textContent = seconds;
                seconds--;

                if (seconds < 0) {
                    clearInterval(countdownInterval);
                    const modal = bootstrap.Modal.getInstance(document.getElementById('uploadModal'));
                    modal.hide();

                    // Reset the modal for next use
                    setTimeout(resetModal, 500);
                }
            }, 1000);

        } else {
            // Parse JSON errors if available
            let errors;
            try {
                errors = JSON.parse(xhr.responseText);
            } catch (err) {
                errors = { message: xhr.responseText };
            }

            // Show errors inside modal
            const formContainer = document.getElementById('uploadForm');
            let html = '';
            if (errors.errors) {
                // Laravel validation errors
                for (const key in errors.errors) {
                    html += `<div class="text-danger fs-12 mb-1">${errors.errors[key].join(', ')}</div>`;
                }
            } else if (errors.message) {
                html = `<div class="text-danger fs-12 mb-1">${errors.message}</div>`;
            }
            formContainer.insertAdjacentHTML('afterbegin', html);
        }
    };

    xhr.onerror = function() {
        alert("An error occurred while uploading the video.");
    };

    xhr.send(formData);
});

// Reset modal to initial state
function resetModal() {
    document.getElementById('uploadContent').style.display = 'block';
    document.getElementById('uploadSuccess').classList.add('d-none');
    document.getElementById('uploadForm').reset();
    document.getElementById('videoPreview').classList.add('d-none');
    document.querySelector('.modal-header h5').textContent = "Upload Video";
    document.querySelector('.modal-header span').textContent = "Post a video to your account";
    selectedFile = null;
}

// Reset modal when it's closed manually
document.getElementById('uploadModal').addEventListener('hidden.bs.modal', function() {
    clearInterval(countdownInterval);
    resetModal();
});
</script>
