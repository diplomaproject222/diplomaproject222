<?php
// index.php
// واجهة الموقع: إدخال رقم الهاتف + خريطة + جرس تنبيهات احترافي
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نظام تتبع المكفوفين باستخدام النظارة</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Leaflet CSS للخرائط -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Font Awesome لأيقونة الجرس -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            font-family: "Tahoma", Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f4f5;
            color: #111827;
        }

        header {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        header .title-group {
            display: flex;
            flex-direction: column;
        }

        header h2 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
        }

        header p {
            margin: 2px 0 0;
            font-size: 13px;
            opacity: 0.9;
        }

        /* الجرس + البادج + قائمة التنبيهات */
        .notif-wrapper {
            position: relative;
        }

        .notif-bell {
            position: relative;
            cursor: pointer;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(15,23,42,0.15);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .notif-bell i {
            font-size: 18px;
        }

        .notif-label {
            font-size: 12px;
        }

        .notif-badge {
            position: absolute;
            top: -4px;
            right: -4px;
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
            top: 40px;
            right: 0;
            width: 260px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(15,23,42,0.18);
            padding: 10px;
            z-index: 1000;
            display: none;
        }

        .notif-dropdown.show {
            display: block;
        }

        .notif-dropdown h4 {
            margin: 0 0 6px;
            font-size: 14px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 4px;
        }

        .notif-item {
            padding: 6px 4px;
            border-radius: 6px;
            margin-bottom: 4px;
            font-size: 13px;
            line-height: 1.4;
        }

        .notif-item:last-child {
            margin-bottom: 0;
        }

        .notif-time {
            display: block;
            font-size: 11px;
            color: #6b7280;
            margin-top: 2px;
        }

        .notif-item.info {
            background: #eff6ff;
        }

        .notif-item.warning {
            background: #fef9c3;
        }

        .notif-item.danger {
            background: #fee2e2;
        }

        .container {
            max-width: 960px;
            margin: 20px auto;
            padding: 15px;
        }

        .card {
            background: white;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(15,23,42,0.08);
            padding: 16px 18px;
            margin-bottom: 16px;
        }

        .card h3 {
            margin: 0 0 8px;
            font-size: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            font-size: 13px;
        }

        input[type="text"] {
            width: 100%;
            padding: 9px 11px;
            margin-bottom: 8px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            font-size: 14px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input[type="text"]:focus {
            border-color: #2563eb;
            outline: none;
            box-shadow: 0 0 0 2px rgba(37,99,235,0.2);
        }

        button {
            padding: 9px 18px;
            border: none;
            border-radius: 999px;
            background: #2563eb;
            color: white;
            font-size: 14px;
            cursor: pointer;
            font-weight: 500;
        }

        button:disabled {
            background: #9ca3af;
            cursor: not-allowed;
        }

        #status {
            margin-top: 8px;
            font-size: 13px;
            color: #555;
        }

        #map {
            margin-top: 10px;
            width: 100%;
            height: 420px;
            border-radius: 14px;
            overflow: hidden;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .notif-wrapper {
                align-self: flex-end;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="title-group">
            <h2>نظام تتبع المكفوفين باستخدام النظارة</h2>
            <p>تتبع موقع الشخص وعرض التنبيهات عبر موقع إلكتروني فقط</p>
        </div>

        <div class="notif-wrapper">
            <div class="notif-bell" id="notifBell">
                <i class="fa-solid fa-bell"></i>
                <span class="notif-label">التنبيهات</span>
                <span class="notif-badge" id="notifCount" style="display:none;">0</span>
            </div>

            <div class="notif-dropdown" id="notifDropdown">
                <h4>التنبيهات الأخيرة</h4>
                <div id="notifList">لا توجد تنبيهات بعد.</div>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="card">
            <h3>بحث عن موقع مستخدم</h3>
            <form id="searchForm">
                <label for="phoneInput">رقم الهاتف</label>
                <input type="text" id="phoneInput" placeholder="مثال: 9XXXXXXX" required>

                <button type="submit" id="searchBtn">عرض الموقع على الخريطة</button>

                <div id="status"></div>
            </form>
        </div>

        <div class="card">
            <h3>الخريطة</h3>
            <div id="map"></div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        // إنشاء الخريطة (افتراضياً على مسقط)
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

        const notifBell    = document.getElementById('notifBell');
        const notifCount   = document.getElementById('notifCount');
        const notifDropdown= document.getElementById('notifDropdown');
        const notifList    = document.getElementById('notifList');

        let currentPhone = null;

        // فتح / إغلاق قائمة التنبيهات عند الضغط على الجرس
        notifBell.addEventListener('click', function () {
            notifDropdown.classList.toggle('show');
        });

        // إغلاق القائمة إذا ضغط المستخدم خارجها
        document.addEventListener('click', function (e) {
            if (!notifBell.contains(e.target) && !notifDropdown.contains(e.target)) {
                notifDropdown.classList.remove('show');
            }
        });

        // تحميل التنبيهات لرقم الهاتف
        function loadNotifications(phone) {
            fetch('get_alerts.php?phone=' + encodeURIComponent(phone))
                .then(response => {
                    if (!response.ok) {
                        throw new Error("لا يمكن جلب التنبيهات حالياً.");
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.status === "ok") {
                        const alerts = data.alerts || [];
                        const count  = data.count || 0;

                        if (count > 0) {
                            notifCount.style.display = "flex";
                            notifCount.textContent = count;
                        } else {
                            notifCount.style.display = "none";
                        }

                        if (alerts.length === 0) {
                            notifList.textContent = "لا توجد تنبيهات لهذا الرقم.";
                            return;
                        }

                        // بناء قائمة التنبيهات
                        notifList.innerHTML = "";
                        alerts.forEach(alert => {
                            const item = document.createElement('div');
                            item.className = 'notif-item ' + (alert.type || 'info');
                            item.innerHTML = `
                                <span>${alert.message}</span>
                                <span class="notif-time">${alert.time}</span>
                            `;
                            notifList.appendChild(item);
                        });
                    } else {
                        notifCount.style.display = "none";
                        notifList.textContent = data.message || "لا توجد تنبيهات.";
                    }
                })
                .catch(err => {
                    console.error(err);
                    notifCount.style.display = "none";
                    notifList.textContent = err.message || "حدث خطأ أثناء جلب التنبيهات.";
                });
        }

        // عند البحث عن رقم هاتف
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const phone = phoneInput.value.trim();
            if (!phone) {
                statusDiv.textContent = "يرجى إدخال رقم الهاتف.";
                return;
            }

            statusDiv.textContent = "جاري البحث عن آخر موقع...";
            searchBtn.disabled = true;

            fetch('get_location.php?phone=' + encodeURIComponent(phone))
                .then(response => {
                    if (!response.ok) {
                        throw new Error("لا يوجد بيانات لهذا الرقم أو حدث خطأ في الخادم.");
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.status === "ok") {
                        const lat = data.lat;
                        const lng = data.lng;

                        // تحريك الخريطة إلى موقع المستخدم
                        map.setView([lat, lng], 16);

                        if (marker) {
                            map.removeLayer(marker);
                        }

                        marker = L.marker([lat, lng]).addTo(map);
                        marker.bindPopup(`
                            <b>آخر موقع للمستخدم</b><br>
                            رقم الهاتف: ${phone}<br>
                            الإحداثيات: ${lat.toFixed(5)}, ${lng.toFixed(5)}<br>
                            الوقت: ${data.time}
                        `).openPopup();

                        statusDiv.textContent = "تم جلب آخر موقع بنجاح.";

                        // حفظ رقم الهاتف الحالي وتحميل التنبيهات الخاصة به
                        currentPhone = phone;
                        loadNotifications(currentPhone);

                    } else {
                        statusDiv.textContent = data.message || "لم يتم العثور على موقع لهذا الرقم.";
                        notifCount.style.display = "none";
                        notifList.textContent = "لا توجد تنبيهات.";
                    }
                })
                .catch(err => {
                    console.error(err);
                    statusDiv.textContent = err.message || "حدث خطأ أثناء الاتصال بالخادم.";
                    notifCount.style.display = "none";
                    notifList.textContent = "تعذّر جلب التنبيهات.";
                })
                .finally(() => {
                    searchBtn.disabled = false;
                });
        });
    </script>
</body>
</html>
