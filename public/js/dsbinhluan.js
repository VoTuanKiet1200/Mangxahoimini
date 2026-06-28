document.addEventListener("DOMContentLoaded", function () {


    const routes = {
        commentStore: document.querySelector('meta[name="route-comment-store"]')?.content || '',
        commentList: document.querySelector('meta[name="route-comment-list"]')?.content || '',
    };
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';





    document.addEventListener("click", function (e) {

        const btn = e.target.closest(".comment-btn");
        if (!btn) return;

        const postBox = btn.closest(".post-box");
        const video = postBox?.querySelector("video");


        if (video && !video.paused) video.pause();

        const postId = btn.dataset.postId;
        if (!postId) return;

        openCommentOverlay(postId);
    });






    const commentForm = document.getElementById("commentForm");
    const inputFile = document.getElementById("commentImage");
    const previewBox = document.getElementById("previewImagebl");
    const previewImg = previewBox?.querySelector(".preview-img");
    const removeBtn = document.getElementById("removePreviewbl");

    if (commentForm) {
        commentForm.addEventListener("submit", function (e) {
            e.preventDefault();

            const formData = new FormData(commentForm);
            const postId = document.getElementById("commentPostId").value;
            const submitBtn = commentForm.querySelector('button[type="submit"]');

            submitBtn.disabled = true;
            showSpinner();

            fetch(routes.commentStore, {
                method: "POST",
                body: formData,
                headers: { "X-CSRF-TOKEN": csrfToken },
            })
                .then(r => r.json())
                .then(data => {
                    submitBtn.disabled = false;

                    if (data.success) {
                        commentForm.reset();
                        previewBox.style.display = "none";
                        previewImg.src = "";
                        loadComments(postId);
                    } else {

                        Swal.fire({
                            icon: "warning",
                            title: "Cảnh báo",
                            text: data.message || "Bình luận không hợp lệ!",
                            timer: 1800,
                            showConfirmButton: false
                        });

                        loadComments(postId);
                    }
                });
        });
    }






    if (inputFile) {
        inputFile.addEventListener("change", (e) => {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (ev) => {
                previewImg.src = ev.target.result;
                previewBox.style.display = "inline-block";
            };
            reader.readAsDataURL(file);
        });
    }

    if (removeBtn) {
        removeBtn.addEventListener("click", () => {
            inputFile.value = "";
            previewImg.src = "";
            previewBox.style.display = "none";
        });
    }






    document.addEventListener("click", function (e) {
        const delBtn = e.target.closest(".delete-comment-btn");
        if (!delBtn) return;

        const id = delBtn.dataset.id;
        if (!id) return;

        if (!confirm("Bạn có chắc muốn xóa bình luận này?")) return;

        fetch(`${routes.commentList}/${id}`, {
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
                "Accept": "application/json"
            },
        })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const item = document.getElementById(`comment-${id}`);
                    if (item) item.remove();
                }
            });
    });






    function openCommentOverlay(postId) {


        if (window.disableAutoPlay) window.disableAutoPlay();

        const overlay = document.getElementById("commentOverlay");
        overlay.style.display = "flex";

        document.getElementById("commentPostId").value = postId;

        loadComments(postId);
    }

    function closeCommentOverlay() {

        const overlay = document.getElementById("commentOverlay");
        overlay.style.display = "none";

        const postId = document.getElementById("commentPostId")?.value;
        if (!postId) return;

        const postBox = document.querySelector(`.post-box[data-post-id="${postId}"]`);


        const video = postBox?.querySelector("video");
        if (video) video.pause();


        document.querySelectorAll("#comments-area video").forEach(v => {
            v.pause();
            v.currentTime = 0;
        });


        if (window.enableAutoPlay) window.enableAutoPlay();
    }

    document.addEventListener("click", function (e) {
        if (e.target.id === "commentOverlay") closeCommentOverlay();
    });






    function loadComments(postId) {
        showSpinner();

        fetch(`${routes.commentList}/${postId}`)
            .then(res => res.text())
            .then(html => {
                const area = document.getElementById("comments-area");
                area.innerHTML = html;


                area.querySelectorAll("video").forEach(v => {
                    v.pause();
                    v.currentTime = 0;
                });
            });
    }






    document.addEventListener("click", function (e) {
        const img = e.target.closest(".imagebl");
        if (!img) return;

        const overlay = document.getElementById("imageOverlaybl");
        document.getElementById("overlayImagebl").src = img.src;
        overlay.style.display = "flex";
    });

    document.addEventListener("click", function (e) {
        if (e.target.id === "imageOverlaybl") {
            e.target.style.display = "none";
        }
    });






    function showSpinner() {
        document.getElementById("comments-area").innerHTML = `
            <div id="loading-spinner" class="loading-spinner">
                <div class="spinner"></div>
                <p>Đang tải bình luận...</p>
            </div>`;
    }

});
