<?php
require 'db.php';

if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Dashboard / لوحة التتبع</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            font-family: "Tahoma", Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #e5e7eb;
            color: #111827;
        }
        .page-wrapper {
            max-width: 1000px;
            margin: 20px auto 30px;
            padding: 0 14px;
        }
        .card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(15,23,42,0.12);
            padding: 18px 20px;
            margin-bottom: 18px;
        }
        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }
        .card-header-title {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .card-header-title h3 {
            margin: 0;
            font-size: 19px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .card-header-title p {
            margin: 0;
            font-size: 13px;
            color: #6b7280;
        }
        label {
            display: block;
            margin-bottom: 4px;
            font-size: 13px;
            font-weight: 600;
        }
        input[type="text"] {
            width: 100%;
            padding: 9px 11px;
            margin-bottom: 8px;
            border-radius: 10px;
            border: 1px solid #d1d5db;
            font-size: 14px;
            background: #f9fafb;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        input[type="text"]:focus {
            border-color: #2563eb;
            outline: none;
            box-shadow: 0 0 0 2px rgba(37,99,235,0.25);
            background: #ffffff;
        }
        button.primary-btn {
            padding: 9px 18px;
            border-radius: 999px;
            border: none;
            background: #2563eb;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 8px rgba(37,99,235,0.40);
        }
        button.primary-btn:disabled {
            background: #9ca3af;
            box-shadow: none;
            cursor: not-allowed;
        }
        #status {
            margin-top: 8px;
            font-size: 13px;
            color: #4b5563;
        }
        #status.error { color: #b91c1c; }

        #map {
            margin-top: 10px;
            width: 100%;
            height: 430px;
            border-radius: 16px;
            overflow: hidden;
        }

        /* إشعارات الجرس */
        .notif-wrapper {
            position: relative;
        }
        .notif-bell {
            position: relative;
            cursor: pointer;
            padding: 6px 10px;
            border-radius: 999px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: #111827;
            border: 1px solid #e5e7eb;
        }
        .notif-bell i {
            font-size: 17px;
            color: #f97316;
        }
        .notif-label {
            font-size: 12px;
        }
        .notif-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 18px;
            height: 18px;
            padding: 0 4px;
            border-radius: 999px;
            background: #dc2626;
            color: #fff;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .notif-dropdown {
            position: absolute;
            top: 38px;
            right: 0;
            width: 270px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 12px 30px rgba(15,23,42,0.25);
            padding: 10px;
            z-index: 200;
            display: none;
        }
        .notif-dropdown.show { display: block; }
        .notif-dropdown h4 {
            margin: 0 0 6px;
            font-size: 14px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 4px;
        }
        .notif-item {
            padding: 6px 6px;
            border-radius: 8px;
            margin-bottom: 4px;
            font-size: 13px;
            line-height: 1.4;
        }
        .notif-item:last-child { margin-bottom: 0; }
        .notif-time {
            display: block;
            font-size: 11px;
            color: #6b7280;
            margin-top: 2px;
        }
        .notif-item.info { background: #eff6ff; }
        .notif-item.warning { background: #fef9c3; }
        .notif-item.danger { background: #fee2e2; }

        @media (max-width: 640px) {
            .card-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .notif-wrapper { align-self: flex-end; }
        }
    </style>
</head>
<body class="lang-en">
    <?php include 'navbar.php'; ?>

    <div class="page-wrapper">
        <div class="card">
            <div class="card-header">
                <div class="card-header-title">
                    <h3>
                        <i class="fa-solid fa-location-dot"></i>
                        <span class="text-en">Tracking Dashboard</span>
                        <span class="text-ar">لوحة تتبع المواقع</span>
                    </h3>
                    <p>
                        <span class="text-en">Enter the user's phone number to see the last location and recent alerts.</span>
                        <span class="text-ar">أدخل رقم هاتف المستخدم لعرض آخر موقع مع التنبيهات الحديثة.</span>
                    </p>
                </div>

                <div class="notif-wrapper">
                    <div class="notif-bell" id="notifBell">
                        <i class="fa-solid fa-bell"></i>
                        <span class="notif-label text-en">Alerts</span>
                        <span class="notif-label text-ar">التنبيهات</span>
                        <span class="notif-badge" id="notifCount" style="display:none;">0</span>
                    </div>
                    <div class="notif-dropdown" id="notifDropdown">
                        <h4>
                            <span class="text-en">Recent Alerts</span>
                            <span class="text-ar">أحدث التنبيهات</span>
                        </h4>
                        <div id="notifList">
                            <span class="text-en">No alerts yet.</span>
                            <span class="text-ar">لا توجد تنبيهات بعد.</span>
                        </div>
                    </div>
                </div>
            </div>

            <form id="searchForm">
                <label for="phoneInput">
                    <span class="text-en">Phone Number</span>
                    <span class="text-ar">رقم الهاتف</span>
                </label>
                <input type="text" id="phoneInput"
                       placeholder="Example: 9XXXXXXX / مثال: 9XXXXXXX" required>

                <button type="submit" id="searchBtn" class="primary-btn">
                    <i class="fa-solid fa-magnifying-glass-location"></i>
                    <span class="text-en">Show Location</span>
                    <span class="text-ar">عرض الموقع</span>
                </button>

                <div id="status"></div>
            </form>
        </div>

        <div class="card" id="mapSection">
            <div class="card-header-title" style="margin-bottom: 8px;">
                <h3>
                    <i class="fa-solid fa-map"></i>
                    <span class="text-en">Tracking Map</span>
                    <span class="text-ar">خريطة التتبع</span>
                </h3>
                <p>
                    <span class="text-en">The last known position of the user will appear on this map.</span>
                    <span class="text-ar">سيظهر آخر موقع معروف للمستخدم على هذه الخريطة.</span>
                </p>
            </div>
            <div id="map"></div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        var map = L.map('map').setView([23.5880, 58.3829], 13);
        var marker = null;

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const form        = document.getElementById('searchForm');
        const phoneInput  = document.getElementById('phoneInput');
        const statusDiv   = document.getElementById('status');
        const searchBtn   = document.getElementById('searchBtn');

        const notifBell     = document.getElementById('notifBell');
        const notifCount    = document.getElementById('notifCount');
        const notifDropdown = document.getElementById('notifDropdown');
        const notifList     = document.getElementById('notifList');

        let currentPhone = null;

        notifBell.addEventListener('click', function () {
            notifDropdown.classList.toggle('show');
        });
        document.addEventListener('click', function (e) {
            if (!notifBell.contains(e.target) && !notifDropdown.contains(e.target)) {
                notifDropdown.classList.remove('show');
            }
        });

        function setStatus(en, ar, isError) {
            statusDiv.classList.toggle('error', !!isError);
            statusDiv.innerHTML =
                '<span class="text-en">' + en + '</span> ' +
                '<span class="text-ar">' + ar + '</span>';
        }

        function loadNotifications(phone) {
            fetch('get_alerts.php?phone=' + encodeURIComponent(phone))
                .then(response => {
                    if (!response.ok) throw new Error("Error alerts");
                    return response.json();
                })
                .then(data => {
                    if (data.status === "ok") {
                        const alerts = data.alerts || [];
                        const count  = data.count || 0;

                        if (count > 0) {
                            notifCount.style.display = "flex";
                            notifCount.textContent   = count;
                        } else {
                            notifCount.style.display = "none";
                        }

                        if (alerts.length === 0) {
                            notifList.innerHTML =
                                '<span class="text-en">No alerts for this phone.</span>' +
                                '<span class="text-ar">لا توجد تنبيهات لهذا الرقم.</span>';
                            return;
                        }

                        notifList.innerHTML = "";
                        alerts.forEach(alert => {
                            const item = document.createElement('div');
                            item.className = 'notif-item ' + (alert.type || 'info');
                            item.innerHTML =
                                '<span>' + alert.message + '</span>' +
                                '<span class="notif-time">' + alert.time + '</span>';
                            notifList.appendChild(item);
                        });
                    } else {
                        notifCount.style.display = "none";
                        notifList.innerHTML =
                            '<span class="text-en">No alerts.</span>' +
                            '<span class="text-ar">لا توجد تنبيهات.</span>';
                    }
                })
                .catch(err => {
                    console.error(err);
                    notifCount.style.display = "none";
                    notifList.innerHTML =
                        '<span class="text-en">Error while loading alerts.</span>' +
                        '<span class="text-ar">خطأ في جلب التنبيهات.</span>';
                });
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const phone = phoneInput.value.trim();
            if (!phone) {
                setStatus("Please enter a phone number.", "يرجى إدخال رقم الهاتف.", true);
                return;
            }

            setStatus("Loading last location...", "جاري جلب آخر موقع...", false);
            searchBtn.disabled = true;

            fetch('get_location.php?phone=' + encodeURIComponent(phone))
                .then(response => {
                    if (!response.ok) throw new Error("No data");
                    return response.json();
                })
                .then(data => {
                    if (data.status === "ok") {
                        const lat = data.lat;
                        const lng = data.lng;

                        map.setView([lat, lng], 16);

                        if (marker) map.removeLayer(marker);
                        marker = L.marker([lat, lng]).addTo(map);
                        marker.bindPopup(
                            "<b>Last Location / آخر موقع</b><br>" +
                            "Phone / الهاتف: " + phone + "<br>" +
                            "Coords / الإحداثيات: " + lat.toFixed(5) + ", " + lng.toFixed(5) + "<br>" +
                            "Time / الوقت: " + data.time
                        ).openPopup();

                        setStatus("Location loaded successfully.", "تم جلب الموقع بنجاح.", false);

                        currentPhone = phone;
                        loadNotifications(currentPhone);
                    } else {
                        setStatus(
                            data.message || "No location found for this phone.",
                            "لم يتم العثور على موقع لهذا الرقم.",
                            true
                        );
                        notifCount.style.display = "none";
                        notifList.innerHTML =
                            '<span class="text-en">No alerts.</span>' +
                            '<span class="text-ar">لا توجد تنبيهات.</span>';
                    }
                })
                .catch(err => {
                    console.error(err);
                    setStatus("Error contacting server.", "حدث خطأ في الاتصال بالخادم.", true);
                    notifCount.style.display = "none";
                    notifList.innerHTML =
                        '<span class="text-en">Error while loading alerts.</span>' +
                        '<span class="text-ar">خطأ في جلب التنبيهات.</span>';
                })
                .finally(() => {
                    searchBtn.disabled = false;
                });
        });
    </script>
</body>
</html>
