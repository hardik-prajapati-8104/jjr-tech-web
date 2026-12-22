/*==============================================================*/
// Career Form JS - validation, resume upload and submission
/*==============================================================*/
(function () {
    "use strict";

    var form = document.getElementById("careerForm");
    if (!form) { return; }

    var MAX_SIZE = 5 * 1024 * 1024; // 5 MB
    var ALLOWED = ["pdf", "doc", "docx"];

    var fileInput = document.getElementById("careerResume");
    var upload = document.getElementById("careerUpload");
    var fileInfo = document.getElementById("careerFileInfo");
    var fileName = document.getElementById("careerFileName");
    var removeBtn = document.getElementById("careerFileRemove");
    var msg = document.getElementById("careerMsg");
    var submitBtn = document.getElementById("careerSubmit");
    var position = document.getElementById("careerPosition");
    var phone = document.getElementById("phone");

    function showMsg(text, ok) {
        msg.textContent = text;
        msg.className = "career-form-msg " + (ok ? "is-success" : "is-error");
    }

    function formatSize(bytes) {
        return bytes < 1048576 ? Math.round(bytes / 1024) + " KB" : (bytes / 1048576).toFixed(1) + " MB";
    }

    function clearFile() {
        fileInput.value = "";
        fileInfo.hidden = true;
        upload.classList.remove("has-file");
    }

    function checkFile(file) {
        var ext = file.name.split(".").pop().toLowerCase();
        if (ALLOWED.indexOf(ext) === -1) { return "Please upload your resume as a PDF, DOC or DOCX file."; }
        if (file.size > MAX_SIZE) { return "Your resume is too large. The maximum size is 5 MB."; }
        return "";
    }

    function handleFile(file) {
        var error = checkFile(file);
        if (error) {
            clearFile();
            showMsg(error, false);
            return false;
        }
        fileName.textContent = file.name + " (" + formatSize(file.size) + ")";
        fileInfo.hidden = false;
        upload.classList.add("has-file");
        msg.textContent = "";
        msg.className = "career-form-msg";
        return true;
    }

    fileInput.addEventListener("change", function () {
        if (fileInput.files.length) { handleFile(fileInput.files[0]); } else { clearFile(); }
    });

    removeBtn.addEventListener("click", function (e) {
        e.preventDefault();
        e.stopPropagation();
        clearFile();
    });

    ["dragenter", "dragover"].forEach(function (evt) {
        upload.addEventListener(evt, function (e) { e.preventDefault(); upload.classList.add("is-drag"); });
    });
    ["dragleave", "drop"].forEach(function (evt) {
        upload.addEventListener(evt, function (e) { e.preventDefault(); upload.classList.remove("is-drag"); });
    });
    upload.addEventListener("drop", function (e) {
        if (e.dataTransfer && e.dataTransfer.files.length) {
            try {
                fileInput.files = e.dataTransfer.files;
            } catch (err) { /* older browsers */ }
            handleFile(e.dataTransfer.files[0]);
        }
    });

    // "Apply Now" buttons on the job cards pre-select the position
    document.querySelectorAll(".career-apply-link").forEach(function (link) {
        link.addEventListener("click", function () {
            var value = link.getAttribute("data-position");
            if (value) { position.value = value; }
        });
    });

    phone.addEventListener("input", function () { phone.setCustomValidity(""); });

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        // Native HTML5 validation (required, email, url ...)
        if (!form.checkValidity()) {
            form.reportValidity();
            showMsg("Please fill in all required fields correctly.", false);
            return;
        }

        // Phone validation (intl-tel-input, when available)
        var iti = phone._iti;
        if (iti && typeof iti.isValidNumber === "function" && !iti.isValidNumber()) {
            phone.setCustomValidity("Please enter a valid phone number.");
            phone.reportValidity();
            phone.focus();
            return;
        }

        if (!fileInput.files.length) {
            showMsg("Please upload your resume.", false);
            return;
        }
        var fileError = checkFile(fileInput.files[0]);
        if (fileError) { showMsg(fileError, false); return; }

        var data = new FormData(form);
        if (iti && typeof iti.getNumber === "function") { data.set("phone", iti.getNumber()); }

        submitBtn.disabled = true;
        submitBtn.classList.add("is-loading");
        var label = submitBtn.innerHTML;
        submitBtn.textContent = "Submitting...";
        showMsg("", true);
        msg.className = "career-form-msg";

        fetch(form.getAttribute("action"), { method: "POST", body: data })
            .then(function (res) { return res.text(); })
            .then(function (text) {
                text = text.trim();
                if (text === "success") {
                    form.reset();
                    clearFile();
                    showMsg("Thank you! Your application has been submitted. Our HR team will contact you soon.", true);
                } else {
                    showMsg(text || "Something went wrong. Please try again.", false);
                }
            })
            .catch(function () {
                showMsg("Unable to submit right now. Please check your connection and try again.", false);
            })
            .then(function () {
                submitBtn.disabled = false;
                submitBtn.classList.remove("is-loading");
                submitBtn.innerHTML = label;
            });
    });
}());
