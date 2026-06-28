function openStoryDang() {
    document.getElementById("overlaystorydang").style.display = "flex";
}


function selectImage() {
    document.getElementById('storyImage').click();
}


function selectVideo() {
    document.getElementById('storyVideo').click();
}


function submitStory() {
    document.getElementById('storyForm').submit();
    closeOverlay();
}


function closeOverlay() {
    const overlay = document.getElementById("overlaystorydang");
    if (overlay) overlay.style.display = "none";
}