/**
 * Weather Widget - Open-Meteo API
 * Lấy thông tin thời tiết từ Open-Meteo API miễn phí
 */

class OpenMeteoWeatherWidget {
    constructor() {
        // API configuration - Open-Meteo miễn phí, không cần API key
        this.apiUrl = "https://api.open-meteo.com/v1/forecast";
        this.timezone = "Asia/Ho_Chi_Minh";
        this.defaultLocation = { lat: 21.0285, lon: 105.8542, name: "Hà Nội" }; // Hà Nội mặc định

        // Map các tỉnh thành Việt Nam với coordinates
        this.vietnamCities = {
            // Centrally-run cities
            hanoi: { lat: 21.0285, lon: 105.8542, name: "Hà Nội" },
            hochiminh: { lat: 10.8231, lon: 106.6297, name: "TP.HCM" },
            danang: { lat: 16.0544, lon: 108.2022, name: "Đà Nẵng" },
            haiphong: { lat: 20.8449, lon: 106.6881, name: "Hải Phòng" },
            cantho: { lat: 10.0452, lon: 105.7469, name: "Cần Thơ" },

            // Provincial-level cities (as per your original 12)
            nhatrang: { lat: 12.2388, lon: 109.1967, name: "Nha Trang" },
            hue: { lat: 16.4637, lon: 107.5909, name: "Huế" },
            vungtau: { lat: 10.4113, lon: 107.1365, name: "Vũng Tàu" },
            dalat: { lat: 11.9404, lon: 108.4583, name: "Đà Lạt" },

            // Provinces you already had
            quangninh: { lat: 21.0064, lon: 107.2925, name: "Quảng Ninh" },
            binhduong: { lat: 11.0904, lon: 106.6519, name: "Bình Dương" },
            dongnai: { lat: 10.8968, lon: 106.8442, name: "Đồng Nai" },

            // Remaining provinces (alphabetical by key)
            angiang: { lat: 10.5149, lon: 105.1132, name: "An Giang" },
            bacgiang: { lat: 21.3093, lon: 106.6165, name: "Bắc Giang" },
            backan: { lat: 22.2572, lon: 105.8589, name: "Bắc Kạn" },
            baclieu: { lat: 9.3477, lon: 105.5097, name: "Bạc Liêu" },
            bacninh: { lat: 21.1212, lon: 106.088, name: "Bắc Ninh" },
            bariavungtau: { lat: 10.582, lon: 107.29, name: "Bà Rịa–Vũng Tàu" },
            bentre: { lat: 10.1094, lon: 106.5526, name: "Bến Tre" },
            binhdinh: { lat: 14.1525, lon: 108.924, name: "Bình Định" },
            binhphuoc: { lat: 11.679, lon: 106.7976, name: "Bình Phước" },
            binhthuan: { lat: 11.1015, lon: 107.9416, name: "Bình Thuận" },
            camau: { lat: 9.0875, lon: 105.032, name: "Cà Mau" },
            caobang: { lat: 22.7731, lon: 106.0017, name: "Cao Bằng" },
            daklak: { lat: 12.8399, lon: 108.2285, name: "Đắk Lắk" },
            daknong: { lat: 12.1289, lon: 107.5874, name: "Đắk Nông" },
            dienbien: { lat: 21.721, lon: 103.0411, name: "Điện Biên" },
            dongthap: { lat: 10.6267, lon: 105.6316, name: "Đồng Tháp" },
            gialai: { lat: 13.7964, lon: 108.2608, name: "Gia Lai" },
            hagiang: { lat: 22.6069, lon: 104.7995, name: "Hà Giang" },
            haiduong: { lat: 20.9444, lon: 106.378, name: "Hải Dương" },
            hanam: { lat: 20.5269, lon: 105.9544, name: "Hà Nam" },
            hatinh: { lat: 18.2879, lon: 105.7843, name: "Hà Tĩnh" },
            haugiang: { lat: 9.7633, lon: 105.638, name: "Hậu Giang" },
            hoabinh: { lat: 20.6609, lon: 105.3925, name: "Hòa Bình" },
            hungyen: { lat: 20.8193, lon: 106.0315, name: "Hưng Yên" },
            khanhhoa: { lat: 12.1961, lon: 108.995, name: "Khánh Hòa" },
            kiengiang: { lat: 9.9114, lon: 105.2534, name: "Kiên Giang" },
            kontum: { lat: 14.6995, lon: 107.9324, name: "Kon Tum" },
            laichau: { lat: 22.3049, lon: 102.9629, name: "Lai Châu" },
            lamdong: { lat: 11.6938, lon: 108.1528, name: "Lâm Đồng" },
            langson: { lat: 21.8567, lon: 106.4424, name: "Lạng Sơn" },
            laocai: { lat: 22.2968, lon: 104.0566, name: "Lào Cai" },
            namdinh: { lat: 20.2712, lon: 106.163, name: "Nam Định" },
            nghean: { lat: 19.3739, lon: 104.9233, name: "Nghệ An" },
            ninhbinh: { lat: 20.1845, lon: 105.9803, name: "Ninh Bình" },
            ninhthuan: { lat: 11.745, lon: 108.8983, name: "Ninh Thuận" },
            phutho: { lat: 21.3212, lon: 105.1267, name: "Phú Thọ" },
            phuyen: { lat: 13.2127, lon: 109.0834, name: "Phú Yên" },
            quangbinh: { lat: 17.5463, lon: 106.2576, name: "Quảng Bình" },
            quangnam: { lat: 15.5973, lon: 107.9758, name: "Quảng Nam" },
            quangngai: { lat: 14.9635, lon: 108.6643, name: "Quảng Ngãi" },
            quangtri: { lat: 16.8581, lon: 106.8589, name: "Quảng Trị" },
            soctrang: { lat: 9.5868, lon: 105.9468, name: "Sóc Trăng" },
            sonla: { lat: 21.1509, lon: 103.8884, name: "Sơn La" },
            tayninh: { lat: 11.4046, lon: 106.0034, name: "Tây Ninh" },
            thaibinh: { lat: 20.5297, lon: 106.3876, name: "Thái Bình" },
            thainguyen: { lat: 21.6499, lon: 105.8351, name: "Thái Nguyên" },
            thanhhoa: { lat: 20.1072, lon: 105.2124, name: "Thanh Hóa" },
            thuathienhue: {
                lat: 16.3375,
                lon: 107.5564,
                name: "Thừa Thiên - Huế",
            },
            travinh: { lat: 9.7705, lon: 106.3564, name: "Trà Vinh" },
            tuyenquang: { lat: 22.1257, lon: 105.209, name: "Tuyên Quang" },
            vinhphuc: { lat: 21.3114, lon: 105.6033, name: "Vĩnh Phúc" },
            tiengiang: { lat: 10.4493, lon: 106.3421, name: "Tiền Giang" },
            vinhlong: { lat: 10.2396, lon: 105.9572, name: "Vĩnh Long" },
            yenbai: { lat: 21.8014, lon: 104.5148, name: "Yên Bái" },
        };

        this.init();
    }

    init() {
        this.requestLocationAndLoadWeather();
        // Cập nhật thời tiết mỗi 10 phút
        setInterval(() => {
            this.requestLocationAndLoadWeather();
        }, 10 * 60 * 1000);
    }

    /**
     * Yêu cầu quyền truy cập vị trí và load thời tiết
     */
    requestLocationAndLoadWeather() {
        if (navigator.geolocation) {
            // Hiển thị loading
            this.showLoadingState();

            // Yêu cầu vị trí với timeout
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    console.log("✅ Đã lấy được vị trí:", position.coords);
                    this.loadWeatherByCoords(
                        position.coords.latitude,
                        position.coords.longitude
                    );
                },
                (error) => {
                    console.log("❌ Không thể lấy vị trí:", error.message);
                    console.log("🔄 Sử dụng vị trí mặc định: Hà Nội");
                    this.loadWeatherByCoords(
                        this.defaultLocation.lat,
                        this.defaultLocation.lon,
                        this.defaultLocation.name
                    );
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 300000, // Cache 5 phút
                }
            );
        } else {
            console.log("⚠️ Trình duyệt không hỗ trợ geolocation");
            this.loadWeatherByCoords(
                this.defaultLocation.lat,
                this.defaultLocation.lon,
                this.defaultLocation.name
            );
        }
    }

    /**
     * Load thời tiết theo coordinates
     */
    async loadWeatherByCoords(lat, lon, cityName = null) {
        try {
            // Nếu không có cityName, tìm thành phố gần nhất
            if (!cityName) {
                cityName = this.findNearestCity(lat, lon);
            }

            const requestUrl = `${
                this.apiUrl
            }?latitude=${lat}&longitude=${lon}&current_weather=true&timezone=${encodeURIComponent(
                this.timezone
            )}`;

            console.log("🌤️ Đang tải thời tiết cho:", cityName);
            console.log("📍 Coordinates:", { lat, lon });
            console.log("🔗 API URL:", requestUrl);

            const response = await $.ajax({
                url: requestUrl,
                method: "GET",
                dataType: "json",
                timeout: 15000,
                headers: {
                    Accept: "application/json",
                    "User-Agent": navigator.userAgent,
                },
            });

            console.log("✅ API Response:", response);

            if (response && response.current_weather) {
                this.updateWeatherDisplay(response, cityName);
            } else {
                throw new Error("Invalid API response format");
            }
        } catch (error) {
            console.error("❌ Error loading weather:", error);
            this.showErrorState();
        }
    }

    /**
     * Tìm thành phố gần nhất dựa trên coordinates
     */
    findNearestCity(lat, lon) {
        let nearestCity = this.defaultLocation.name;
        let minDistance = Infinity;

        Object.values(this.vietnamCities).forEach((city) => {
            const distance = this.calculateDistance(
                lat,
                lon,
                city.lat,
                city.lon
            );
            if (distance < minDistance) {
                minDistance = distance;
                nearestCity = city.name;
            }
        });

        console.log(
            `📍 Thành phố gần nhất: ${nearestCity} (${Math.round(
                minDistance
            )}km)`
        );
        return nearestCity;
    }

    /**
     * Tính khoảng cách giữa 2 điểm (Haversine formula)
     */
    calculateDistance(lat1, lon1, lat2, lon2) {
        const R = 6371; // Bán kính Trái Đất (km)
        const dLat = ((lat2 - lat1) * Math.PI) / 180;
        const dLon = ((lon2 - lon1) * Math.PI) / 180;
        const a =
            Math.sin(dLat / 2) * Math.sin(dLat / 2) +
            Math.cos((lat1 * Math.PI) / 180) *
                Math.cos((lat2 * Math.PI) / 180) *
                Math.sin(dLon / 2) *
                Math.sin(dLon / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
    }

    /**
     * Cập nhật hiển thị thời tiết
     */
    updateWeatherDisplay(data, cityName) {
        const weather = data.current_weather;
        const temperature = Math.round(weather.temperature);
        const windSpeed = Math.round(weather.windspeed);
        const isDay = weather.is_day === 1;
        const weatherCode = weather.weathercode;

        // Chuyển đổi WMO weather code thành FontAwesome icon
        const iconClass = this.getWeatherIcon(weatherCode, isDay);
        const weatherDescription = this.getWeatherDescription(weatherCode);

        // HTML cho thời tiết
        const weatherHtml = `
            <i class="${iconClass} text-yellow-500 mr-1" title="${weatherDescription}"></i>
            <span>${temperature}°C ${cityName}</span>
        `;

        // Cập nhật cả desktop và mobile
        $(".weather-info, .mobile-weather-info").html(weatherHtml);

        // Cache dữ liệu
        const weatherCache = {
            temperature: temperature,
            city: cityName,
            description: weatherDescription,
            iconClass: iconClass,
            windSpeed: windSpeed,
            weatherCode: weatherCode,
            isDay: isDay,
            coordinates: {
                lat: data.latitude,
                lon: data.longitude,
            },
            timestamp: Date.now(),
        };

        localStorage.setItem(
            "openMeteoWeatherCache",
            JSON.stringify(weatherCache)
        );

        console.log("✅ Đã cập nhật thời tiết:", weatherCache);
    }

    /**
     * Chuyển đổi WMO Weather Code thành FontAwesome icon
     * Ref: https://open-meteo.com/en/docs#weather-codes
     * PUBLIC METHOD - Có thể gọi từ bên ngoài
     */
    getWeatherIcon(code, isDay = true) {
        const iconMap = {
            // Clear sky
            0: isDay ? "fas fa-sun" : "fas fa-moon",

            // Mainly clear, partly cloudy, and overcast
            1: isDay ? "fas fa-sun" : "fas fa-moon",
            2: isDay ? "fas fa-cloud-sun" : "fas fa-cloud-moon",
            3: "fas fa-cloud",

            // Fog and depositing rime fog
            45: "fas fa-smog",
            48: "fas fa-smog",

            // Drizzle: Light, moderate, and dense intensity
            51: "fas fa-cloud-drizzle",
            53: "fas fa-cloud-drizzle",
            55: "fas fa-cloud-rain",

            // Freezing Drizzle: Light and dense intensity
            56: "fas fa-cloud-rain",
            57: "fas fa-cloud-rain",

            // Rain: Slight, moderate and heavy intensity
            61: "fas fa-cloud-rain",
            63: "fas fa-cloud-rain",
            65: "fas fa-cloud-showers-heavy",

            // Freezing Rain: Light and heavy intensity
            66: "fas fa-cloud-rain",
            67: "fas fa-cloud-showers-heavy",

            // Snow fall: Slight, moderate, and heavy intensity
            71: "fas fa-snowflake",
            73: "fas fa-snowflake",
            75: "fas fa-snowflake",

            // Snow grains
            77: "fas fa-snowflake",

            // Rain showers: Slight, moderate, and violent
            80: "fas fa-cloud-rain",
            81: "fas fa-cloud-rain",
            82: "fas fa-cloud-showers-heavy",

            // Snow showers slight and heavy
            85: "fas fa-snowflake",
            86: "fas fa-snowflake",

            // Thunderstorm: Slight or moderate
            95: "fas fa-bolt",

            // Thunderstorm with slight and heavy hail
            96: "fas fa-bolt",
            99: "fas fa-bolt",
        };

        return iconMap[code] || "fas fa-cloud";
    }

    /**
     * Lấy mô tả thời tiết theo WMO code
     * PUBLIC METHOD - Có thể gọi từ bên ngoài
     */
    getWeatherDescription(code) {
        const descriptions = {
            0: "Trời quang",
            1: "Ít mây",
            2: "Mây rải rác",
            3: "Nhiều mây",
            45: "Sương mù",
            48: "Sương mù đọng sương",
            51: "Mưa phùn nhẹ",
            53: "Mưa phùn vừa",
            55: "Mưa phùn nặng",
            56: "Mưa phùn đóng băng nhẹ",
            57: "Mưa phùn đóng băng nặng",
            61: "Mưa nhẹ",
            63: "Mưa vừa",
            65: "Mưa nặng",
            66: "Mưa đóng băng nhẹ",
            67: "Mưa đóng băng nặng",
            71: "Tuyết nhẹ",
            73: "Tuyết vừa",
            75: "Tuyết nặng",
            77: "Hạt tuyết",
            80: "Mưa rào nhẹ",
            81: "Mưa rào vừa",
            82: "Mưa rào nặng",
            85: "Tuyết rào nhẹ",
            86: "Tuyết rào nặng",
            95: "Giông bão",
            96: "Giông bão có mưa đá nhẹ",
            99: "Giông bão có mưa đá nặng",
        };

        return descriptions[code] || "Không xác định";
    }

    /**
     * Hiển thị trạng thái loading
     */
    showLoadingState() {
        const loadingHtml = `
            <i class="fas fa-spinner fa-spin text-gray-400 mr-1"></i>
            <span class="text-gray-500">Đang tải...</span>
        `;
        $(".weather-info, .mobile-weather-info").html(loadingHtml);
    }

    /**
     * Hiển thị trạng thái lỗi
     */
    showErrorState() {
        // Thử dùng cache trước
        const cachedData = localStorage.getItem("openMeteoWeatherCache");
        if (cachedData) {
            const data = JSON.parse(cachedData);
            // Sử dụng cache nếu không quá 1 giờ
            if (Date.now() - data.timestamp < 60 * 60 * 1000) {
                const weatherHtml = `
                    <i class="${data.iconClass} text-yellow-500 mr-1"></i>
                    <span>${data.temperature}°C ${data.city}</span>
                `;
                $(".weather-info, .mobile-weather-info").html(weatherHtml);
                console.log("📦 Sử dụng cache thời tiết:", data);
                return;
            }
        }

        // Hiển thị lỗi nếu không có cache
        const errorHtml = `
            <i class="fas fa-exclamation-triangle text-red-500 mr-1"></i>
            <span class="text-sm text-gray-500">Lỗi thời tiết</span>
        `;
        $(".weather-info, .mobile-weather-info").html(errorHtml);
    }

    /**
     * Manual refresh
     */
    refresh() {
        console.log("🔄 Làm mới thời tiết thủ công...");
        this.requestLocationAndLoadWeather();
    }

    /**
     * Đổi vị trí theo tên thành phố
     */
    changeLocation(cityKey) {
        if (this.vietnamCities[cityKey]) {
            const city = this.vietnamCities[cityKey];
            console.log(`📍 Chuyển sang ${city.name}`);
            this.loadWeatherByCoords(city.lat, city.lon, city.name);
        } else {
            console.error("❌ Thành phố không hợp lệ:", cityKey);
        }
    }

    /**
     * Lấy danh sách tất cả thành phố
     */
    getAllCities() {
        return this.vietnamCities;
    }
}

// Khởi tạo widget khi DOM ready
$(document).ready(function () {
    console.log("🌤️ Khởi tạo Open-Meteo Weather Widget...");
    window.openMeteoWeather = new OpenMeteoWeatherWidget();

    // Expose methods cho debugging
    window.refreshWeather = () => window.openMeteoWeather.refresh();
    window.changeWeatherLocation = (cityKey) =>
        window.openMeteoWeather.changeLocation(cityKey);
    window.getWeatherCities = () => window.openMeteoWeather.getAllCities();

    console.log("🎮 Debug commands:");
    console.log("- refreshWeather(): Làm mới thời tiết");
    console.log('- changeWeatherLocation("hochiminh"): Đổi vị trí');
    console.log("- getWeatherCities(): Xem danh sách thành phố");
});

// Export class
export default OpenMeteoWeatherWidget;
