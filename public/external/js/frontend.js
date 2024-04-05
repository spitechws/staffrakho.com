function closeModal(modelId) {
    $("#" + modelId).modal("hide");
}

function submitForm(formId) {
    document.getElementById(formId).submit();
}

function loadCommonModal(ajaxUrl, modalTitle) {
    var modelId = "#commonModal";
    $.ajax({
        url: ajaxUrl,
        type: "GET",
        success: function (response) {
            $(modelId + " .modal-title").html(modalTitle);
            $(modelId + " .modal-body").html(response);

            // Remove previous modal instance if exists
            $(modelId).data("bs.modal", null);

            // Create new modal instance
            // Create new modal instance with options
            var myModal = new bootstrap.Modal($(modelId)[0], {
                keyboard: true,
                focus: true,
                backdrop: "static",
            });

            // Show the modal
            myModal.show();
        },
    });
}

function playVideos() {
    var mediaElements = document.querySelectorAll("video, audio"),
        total = mediaElements.length;

    for (var i = 0; i < total; i++) {
        new MediaElementPlayer(mediaElements[i], {
            pluginPath:
                "https://cdn.jsdelivr.net/npm/mediaelement@4.2.7/build/",
            shimScriptAccess: "always",
            success: function () {
                var target = document.body.querySelectorAll(".player"),
                    targetTotal = target.length;
                for (var j = 0; j < targetTotal; j++) {
                    target[j].style.visibility = "visible";
                }
            },
        });
    }
}
