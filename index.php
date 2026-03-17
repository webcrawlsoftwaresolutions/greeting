<?php
// index.php
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Greeting Image Generator</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Poppins font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;900&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

       body {
    font-family: "Poppins", "Segoe UI", Arial, sans-serif;
    background: url("images/bg.png") no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #1f2933;
}


        .wrapper {
            width: 100%;
            max-width: 1100px;
            padding: 16px;
            margin: 0 auto;
        }

        .container {
    display: flex;
    gap: 24px;
    background: #ffffff; /* keep white overlay if you want */
    border-radius: 16px;
    box-shadow: 0 18px 40px rgba(15, 23, 42, 0.12);
    padding: 20px;
    width: 100%;
    align-items: center;

    /* Add these lines */
    background-image: url("images/fbg.png");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}



        .left,
        .right {
            flex: 1;
            min-width: 0;
        }

        .left {
            border-right: 1px solid #e5e7eb;
            padding-right: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right {
            padding-left: 20px;
            text-align: center;
        }

        .section-title {
            font-size: 1.05rem;
            margin-bottom: 14px;
            font-weight: 600;
            color: #111827;
        }

        form label {
            display: block;
            margin-bottom: 12px;
            font-size: 0.9rem;
            color: #4b5563;
        }

        input[type="text"],
        select.text-input {
            width: 100%;
            padding: 10px 12px;
            margin-top: 4px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            font-size: 0.95rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input[type="text"]:focus,
        select.text-input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.25);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 16px;
            border-radius: 999px;
            border: none;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease, box-shadow 0.2s ease, transform 0.1s ease;
            white-space: nowrap;
        }

        .btn-secondary {
            background: #f3f4f6;
            color: #111827;
            border: 1px solid #e5e7eb;
        }

        .btn-secondary:hover:not(:disabled) {
            background: #e5e7eb;
        }

        .btn-secondary:disabled,
        .btn-download-small:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            box-shadow: none;
            transform: none;
        }

        .btn-row {
            display: flex;
            gap: 10px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        #previewImage {
            max-width: 100%;
            border-radius: 14px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.15);
            background: #f9fafb;
            display: block;
        }

        .image-wrapper {
            display: inline-block;
            max-width: 100%;
        }

        .download-small-wrapper {
            margin-top: 10px;
            text-align: center;
        }

        .btn-download-small {
            padding: 6px 14px;
            border-radius: 999px;
            border: none;
            background: #075599;
            color: #f9fafb;
            font-size: 0.78rem;
            display: none;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.4);
            transition: background 0.15s ease, transform 0.1s ease, box-shadow 0.15s ease;
        }

        .btn-download-small span.icon {
            font-size: 0.9rem;
        }

        .btn-download-small:hover:not(:disabled) {
            background: #075599;
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(15, 23, 42, 0.7);
        }

        .placeholder-text {
            font-size: 0.9rem;
            color: #6b7280;
            margin-top: 8px;
        }

        @media (max-width: 900px) {
            .container {
                padding: 18px;
            }
        }

        @media (max-width: 768px) {
            body {
                align-items: flex-start;
            }
            .wrapper {
                padding: 12px;
            }
            .container {
                flex-direction: column-reverse;
                padding: 16px;
                gap: 16px;
                align-items: stretch;
            }
            .left {
                border-right: none;
                border-top: 1px solid #e5e7eb;
                padding-right: 0;
                padding-top: 16px;
                padding-bottom: 0;
            }
            .right {
                padding-left: 0;
                padding-top: 0;
            }
            .btn-row {
                justify-content: flex-start;
            }
        }

        @media (max-width: 480px) {
            .container {
                gap: 12px;
                padding: 14px;
            }
            .btn-row {
                flex-direction: column;
                align-items: stretch;
            }
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="container">
        <!-- Left side form -->
        <div class="left">
            <form id="infoForm" onsubmit="return false;">
                <label>
                    Select your greeting
                    <select id="imageSelect" class="text-input">
                        <option value="">-- Select greeting --</option>
                    </select>
                </label>

                <h2 class="section-title">Enter Your Details</h2>

                <label>
                    Name
                    <input type="text" id="nameInput" placeholder="Enter recipient name" required>
                </label>
                <label>
                    Designation
                    <input type="text" id="designationInput" placeholder="Enter designation" required>
                </label>

                <div class="btn-row">
                    <button type="button" id="clearBtn" class="btn btn-secondary">Clear</button>
                </div>
            </form>
        </div>

        <!-- Right side image -->
        <div class="right" id="previewSection">
            <h2 class="section-title"></h2>
            <div class="image-wrapper">
                <img id="previewImage" src="" alt="Greeting Image">
            </div>
            <div class="download-small-wrapper">
                <button type="button" id="downloadBtnSmall" class="btn-download-small" disabled>
                    <span>Download image</span>
                    <span class="icon">⬇</span>
                </button>
            </div>
            <div class="placeholder-text" id="previewNote">
                Latest greeting image uploaded by admin will appear here.
            </div>
        </div>
    </div>
</div>

<!-- Hidden canvas for drawing -->
<canvas id="canvas" style="display:none;"></canvas>

<script>
let baseImageSrc = "";
let latestImagePath = "";

// load all images for dropdown (latest 6)
async function loadImageList() {
    try {
        const res = await fetch('get_all_images.php');
        const data = await res.json();
        if (!data.success || !Array.isArray(data.images)) return;

        const select = document.getElementById('imageSelect');
        const latestSix = data.images.slice(0, 6);
        latestSix.forEach(img => {
            const opt = document.createElement('option');
            opt.value = img.path;
            opt.textContent = img.name;
            select.appendChild(opt);
        });

        if (latestImagePath) {
            select.value = latestImagePath;
        }
    } catch (e) {
        console.error('loadImageList error', e);
    }
}

// dropdown change
document.getElementById('imageSelect').addEventListener('change', function () {
    const val = this.value;
    if (!val) return;

    baseImageSrc = val;

    const canvas = document.getElementById('canvas');
    const ctx = canvas.getContext('2d');
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    document.getElementById('previewNote').textContent =
        "";

    const { name, designation } = getCurrentInputs();
    redrawGreeting(name, designation);
    updateDownloadVisibility();
});

// load latest image
async function loadGreetingImage() {
    try {
        const res = await fetch('get_latest_image.php');
        const data = await res.json();
        if (data.success && data.image_path) {
            const img = document.getElementById('previewImage');
            baseImageSrc    = data.image_path;
            latestImagePath = data.image_path;
            img.src = baseImageSrc;
            document.getElementById('previewNote').textContent =
                "";
            const { name, designation } = getCurrentInputs();
            redrawGreeting(name, designation);
        } else {
            document.getElementById('previewImage').alt = "No greeting image uploaded";
            document.getElementById('previewNote').textContent =
                "No greeting image available. Please upload one from the admin panel.";
        }
    } catch (e) {
        console.error(e);
        document.getElementById('previewImage').alt = "Error loading image";
        document.getElementById('previewNote').textContent =
            "Error loading image from server.";
    }
}

// fit text
function fitText(ctx, text, maxWidth, baseFontSize, minFontSize) {
    if (!text) return baseFontSize;
    let fontSize = baseFontSize;
    ctx.font = "normal " + fontSize + "px Poppins";
    let metrics = ctx.measureText(text);
    while (metrics.width > maxWidth && fontSize > minFontSize) {
        fontSize -= 1;
        ctx.font = "normal " + fontSize + "px Poppins";
        metrics = ctx.measureText(text);
    }
    return fontSize;
}

function getCurrentInputs() {
    return {
        name: document.getElementById('nameInput').value.trim(),
        designation: document.getElementById('designationInput').value.trim()
    };
}

// core drawing
function redrawGreeting(name, designation) {
    if (!baseImageSrc) return;

    const canvas = document.getElementById('canvas');
    const ctx    = canvas.getContext('2d');

    const imageObj = new Image();
    imageObj.crossOrigin = "anonymous";
    imageObj.onload = function() {
        canvas.width  = imageObj.width;
        canvas.height = imageObj.height;

        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(imageObj, 0, 0);

        ctx.fillStyle    = "#075599";
        ctx.textAlign    = "center";
        ctx.textBaseline = "middle";

        const nameText    = name || "";
        const desigText   = designation || "";
        const companyText = "VA Tech WABAG Limited";

        // responsive baseline and widths
        const yPos    = canvas.height * 0.88;
        const lineGap = Math.max(40, canvas.height * 0.04); // scale with height
        const maxWidth = canvas.width * 0.6;                // 60% of width for text block

        // Name font size responsive: larger images -> bigger name
        const baseNameSize = Math.max(28, Math.min(30, canvas.width * 0.05));
        let nameFontSize = baseNameSize;
        ctx.font = "500 " + nameFontSize + "px Poppins";
        if (nameText) {
            ctx.fillText(nameText, canvas.width / 2, yPos - lineGap / 2);
        }

        // Designation
        const baseDesigSize = Math.max(18, Math.min(25, canvas.width * 0.03));
        let desigFontSize = fitText(ctx, desigText, maxWidth, baseDesigSize, 12);
        ctx.font = "normal " + desigFontSize + "px Poppins";
        if (desigText) {
            ctx.fillText(desigText, canvas.width / 2, yPos + lineGap / 2.5);
        }

        // Company
        const baseCompanySize = Math.max(16, Math.min(35, canvas.width * 0.025));
        let companyFontSize = fitText(ctx, companyText, maxWidth, baseCompanySize, 10);
        ctx.font = "normal " + companyFontSize + "px Poppins";
        ctx.fillText(companyText, canvas.width / 2, yPos + lineGap * 1.3);

        document.getElementById('previewImage').src = canvas.toDataURL('image/png');
    };

    imageObj.src = baseImageSrc;
}

// show/hide download based on inputs
function updateDownloadVisibility() {
    const { name, designation } = getCurrentInputs();
    const dlBtnSmall = document.getElementById('downloadBtnSmall');

    if (name && designation && baseImageSrc) {
        dlBtnSmall.disabled = false;
        dlBtnSmall.style.display = 'inline-flex';
    } else {
        dlBtnSmall.disabled = true;
        dlBtnSmall.style.display = 'none';
    }
}

// live update on typing
document.getElementById('nameInput').addEventListener('input', function () {
    const { name, designation } = getCurrentInputs();
    redrawGreeting(name, designation);
    updateDownloadVisibility();
});

document.getElementById('designationInput').addEventListener('input', function () {
    const { name, designation } = getCurrentInputs();
    redrawGreeting(name, designation);
    updateDownloadVisibility();
});

// download button
document.getElementById('downloadBtnSmall').addEventListener('click', function() {
    if (this.disabled) return;

    const canvas = document.getElementById('canvas');
    if (!canvas.width || !canvas.height) {
        alert("Please enter text first.");
        return;
    }

    const link = document.createElement('a');
    link.href = canvas.toDataURL('image/png');
    link.download = 'greeting.png';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
});

// clear
document.getElementById('clearBtn').addEventListener('click', function() {
    const canvas = document.getElementById('canvas');
    const ctx    = canvas.getContext('2d');

    document.getElementById('infoForm').reset();
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    if (baseImageSrc) {
        document.getElementById('previewImage').src = baseImageSrc;
    }

    updateDownloadVisibility();
});

// init
(async function init() {
    await loadGreetingImage();
    await loadImageList();
})();
</script>

</body>
</html>
