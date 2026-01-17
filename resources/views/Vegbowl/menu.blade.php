@extends('Layouts.app')
@section('title','Vegbowl |Menu')
@section('content')
<link rel="stylesheet" href="{{asset('css/menu.css')}}">
    <section class="food-menu-section">
        <div class="container">

            <!------------------------ HEADER -------------->

            <div class="menu-header d-flex justify-content-between align-items-center">
                <div>
                    <h2>Our Food Menu</h2>
                    <div class="month-selector-container">
                        <div class="selector-item">
                            <label for="month-select">Select Month:</label>
                            <select id="month-select" class="month-dropdown">
                                <option value="January">January</option>
                                <option value="February">February</option>
                                <option value="March">March</option>
                                <option value="April">April</option>
                                <option value="May">May</option>
                                <option value="June">June</option>
                                <option value="July">July</option>
                                <option value="August">August</option>
                                <option value="September">September</option>
                                <option value="October">October</option>
                                <option value="November">November</option>
                                <option value="December">December</option>
                            </select>
                        </div>
                        <div class="selector-item">
                            <label for="start-date">Start Date:</label>
                            <input type="date" id="start-date" class="date-input">
                        </div>
                    </div>
                </div>

                <div class="week-tabs">
                    <button class="week-btn active">1<sup>st</sup><br>Week</button>
                    <button class="week-btn">2<sup>nd</sup><br>Week</button>
                    <button class="week-btn">3<sup>rd</sup><br>Week</button>
                    
                    <button class="week-btn add">+</button>
                </div>
            </div>

            <!-- MENU CARDS -->
            <section class="menu-section">
                <div class="container">
                    <div class="menu-grid">

                        <!-- CARD -->
                        <div class="menu-card">
                            <h4>Curries</h4>
                            <img src="img/curry.jpg" alt="">
                            <button>Paneer Butter Masala</button>
                            <button class="active">Chole Batane</button>
                            <button>Mixed Veg Curry</button>
                        </div>

                        <div class="menu-card">
                            <h4>Liquid Items</h4>
                            <img src="img/sambar.jpeg" alt="">
                            <button>Sambar</button>
                            <button>Charu</button>
                            <button class="active">Rasam</button>
                        </div>

                        <div class="menu-card">
                            <h4>Dal</h4>
                            <img src="img/dal.jpg" alt="">
                            <button class="active">Dal Tadka</button>
                            <button>Pappu Tomata</button>
                            <button>Mudha Pappu</button>
                        </div>

                        <div class="menu-card">
                            <h4>Fry</h4>
                            <img src="img/fry.jpg" alt="">
                            <button>Potato Fry</button>
                            <button class="active">Paneer Fry</button>
                            <button>Bhindi Fry</button>
                        </div>

                        <div class="menu-card">
                            <h4>Pickles</h4>
                            <img src="img/about3.jpeg" alt="">
                            <button>Mango</button>
                            <button>Magaya</button>
                            <button class="active">Tomato</button>
                        </div>

                    </div>
                </div>
            </section>


            <!-- DAYS -->
            <div class="week-days">
                <span>1<sup>st</sup> Week</span>
            </div>

            <div class="day-week-bar">

                <!-- DAYS -->
                <div class="day-tabs">
                    <button>Sun</button>
                    <button class="active">Mon</button>
                    <button>Tue</button>
                    <button>Wed</button>
                    <button>Thu</button>
                    <button>Fri</button>
                    <button>Sat</button>
                </div>

                <div class="line"></div>
                <!-- PAY NOW -->
                <a href="{{route('popup')}}" class="pay-now-btn">Pay Now</a>


            </div>



            <!-- ARROWS -->
            <div class="nav-arrows">
                <button id="prev-day">&lsaquo;</button>
                <button id="next-day">&rsaquo;</button>
            </div>

        </div>
        </div>
    </section>

    <!-- =============================== PICKLES BANNER =============================== -->
    <section class="pickles-banner">
        <div class="container banner-inner">

            <div class="banner-content">
                <h3 class="banner-title">
                    Our Authentic <br>Traditional Pickles
                </h3>

                <a href="#" class="btn btn-shop-now">
                    <i class="fas fa-shopping-cart text-white me-2"></i> Shop Now
                </a>
            </div>

        </div>

        <div class="banner-separator"></div>
    </section>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            /* ================= DATA STRUCTURE ================= */
            // key: "Week X", value: { "Day": { category: "selectedItem", ... } }
            let menuState = JSON.parse(localStorage.getItem('vegBowlMenuV3')) || {
                "1st Week": { "Sun": {}, "Mon": {}, "Tue": {}, "Wed": {}, "Thu": {}, "Fri": {}, "Sat": {} }
            };

            function saveToStorage() {
                localStorage.setItem('vegBowlMenuV3', JSON.stringify(menuState));
            }

            function getCurrentWeek() {
                const activeBtn = document.querySelector(".week-btn.active");
                if (!activeBtn) return "1st Week";
                if (activeBtn.innerText.includes("+")) return "1st Week";
                return activeBtn.innerText.split("\n")[0].trim() + " Week";
            }

            function getCurrentDay() {
                return document.querySelector(".day-tabs button.active")?.dataset.day || "active";
            }

            /* ================= DATE CALCULATION ================= */

            const dateInput = document.getElementById('start-date');
            const monthSelect = document.getElementById('month-select');
            let context = JSON.parse(localStorage.getItem('vegBowlContext')) || {};

            // Initialize date from context or today
            if (context.startDate) {
                dateInput.value = context.startDate;
            } else {
                const today = new Date().toISOString().split('T')[0];
                dateInput.value = today;
                context.startDate = today;
                localStorage.setItem('vegBowlContext', JSON.stringify(context));
            }

            function getCalculatedDate(weekStr, dayStr) {
                const startDate = new Date(dateInput.value);
                if (isNaN(startDate.getTime())) return null;

                const weekNum = parseInt(weekStr) || 1;
                const daysMap = { "Sun": 0, "Mon": 1, "Tue": 2, "Wed": 3, "Thu": 4, "Fri": 5, "Sat": 6 };
                const targetDayIndex = daysMap[dayStr];

                const startDayIndex = startDate.getDay();
                const dayOffset = targetDayIndex - startDayIndex;
                const weekOffset = (weekNum - 1) * 7;

                const resultDate = new Date(startDate);
                resultDate.setDate(startDate.getDate() + dayOffset + weekOffset);
                return resultDate;
            }

            function updateDayTabDates() {
                const week = getCurrentWeek();
                const dayButtons = document.querySelectorAll(".day-tabs button");

                dayButtons.forEach(btn => {
                    const day = btn.innerText.split("\n")[0].trim();
                    btn.dataset.day = day;    // store day name in dataset
                    const calcDate = getCalculatedDate(week, day);

                    if (calcDate) {
                        let dateLabel = btn.querySelector(".day-date-label");
                        if (!dateLabel) {
                            dateLabel = document.createElement("span");
                            dateLabel.className = "day-date-label";
                            btn.appendChild(dateLabel);
                        }
                        const options = { month: 'short', day: 'numeric' };
                        dateLabel.innerText = calcDate.toLocaleDateString(undefined, options);
                        btn.dataset.fullDate = calcDate.toISOString().split('T')[0];
                    }
                });
            }

            dateInput.addEventListener('change', function () {
                let context = JSON.parse(localStorage.getItem('vegBowlContext')) || {};
                context.startDate = this.value;

                // Auto-sync month dropdown
                const selectedDate = new Date(this.value);
                if (!isNaN(selectedDate.getTime())) {
                    const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
                    const monthName = months[selectedDate.getMonth()];
                    monthSelect.value = monthName;
                    context.month = monthName;
                }

                localStorage.setItem('vegBowlContext', JSON.stringify(context));
                updateDayTabDates();
                restoreSelections();
            });

            /* ================= MONTH SELECTION ================= */

            if (context.month) {
                monthSelect.value = context.month;
            }

            monthSelect.addEventListener('change', function () {
                let context = JSON.parse(localStorage.getItem('vegBowlContext')) || {};
                context.month = this.value;
                localStorage.setItem('vegBowlContext', JSON.stringify(context));
            });

            function updateWeekLabel() {
                const week = getCurrentWeek();
                const label = document.querySelector(".week-days span");
                if (label) {
                    label.innerHTML = week.replace("st", "<sup>st</sup>").replace("nd", "<sup>nd</sup>").replace("rd", "<sup>rd</sup>").replace("th", "<sup>th</sup>");
                }
            }

            /* ================= VALIDATION LOGIC ================= */

            function validateCard(card) {
                const category = card.querySelector('h4').innerText.trim();
                const day = getCurrentDay();
                const week = getCurrentWeek();
                const hasSelection = menuState[week] && menuState[week][day] && menuState[week][day][category];

                if (hasSelection)
                 {
                    card.classList.add('card-selected');
                    card.classList.remove('card-error');
                } else {
                    card.classList.remove('card-selected');
                }
            }

            function validateAllCards() {
                const cards = document.querySelectorAll('.menu-card');
                let allValid = true;
                let firstError = null;

                cards.forEach(card => {
                    const category = card.querySelector('h4').innerText.trim();
                    const day = getCurrentDay();
                    const week = getCurrentWeek();
                    const hasSelection = menuState[week] && menuState[week][day] && menuState[week][day][category];

                    if (!hasSelection) {
                        card.classList.add('card-error');
                        card.classList.remove('card-selected');
                        allValid = false;
                        if (!firstError) firstError = card;
                    } else {
                        card.classList.remove('card-error');
                        card.classList.add('card-selected');
                    }
                });

                if (!allValid && firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    alert("Your meal is incomplete. Please select one item from each category for the current week.");
                }

                return allValid;
            }

            /* ================= RESTORE SELECTIONS ================= */

            function restoreSelections() {
                const day = getCurrentDay();
                const week = getCurrentWeek();
                const dayData = (menuState[week] && menuState[week][day]) ? menuState[week][day] : {};

                document.querySelectorAll('.menu-card').forEach(card => {
                    const category = card.querySelector('h4').innerText.trim();
                    const selectedItem = dayData[category];

                    const buttons = card.querySelectorAll('button');
                    buttons.forEach(btn => {
                        btn.classList.remove('active');
                        if (selectedItem && btn.innerText.trim() === selectedItem) {
                            btn.classList.add('active');
                        }
                    });
                    validateCard(card);
                });
                updateWeekLabel();
                updateDayTabDates();
            }

            /* ================= WEEK SELECTION ================= */

            const weekTabs = document.querySelector(".week-tabs");
            const maxWeeks = 5;

            weekTabs.addEventListener("click", function (e) {
                const target = e.target.closest(".week-btn");
                if (!target) return;

                if (target.classList.contains("add")) {
                    const currentWeeks = weekTabs.querySelectorAll(".week-btn:not(.add)").length;
                    if (currentWeeks >= maxWeeks) {
                        alert("Maximum weeks reached!");
                        return;
                    }
                    const newWeekNum = currentWeeks + 1;
                    const newBtn = document.createElement("button");
                    newBtn.className = "week-btn";
                    let suffix = "th";
                    if (newWeekNum === 1) suffix = "st";
                    else if (newWeekNum === 2) suffix = "nd";
                    else if (newWeekNum === 3) suffix = "rd";
                    newBtn.innerHTML = `${newWeekNum}<sup>${suffix}</sup><br>Week`;
                    weekTabs.insertBefore(newBtn, target);

                    const weekKey = `${newWeekNum}${suffix} Week`;
                    if (!menuState[weekKey]) {
                        menuState[weekKey] = { "Sun": {}, "Mon": {}, "Tue": {}, "Wed": {}, "Thu": {}, "Fri": {}, "Sat": {} };
                        saveToStorage();
                    }
                    return;
                }

                weekTabs.querySelectorAll(".week-btn").forEach(btn => btn.classList.remove("active"));
                target.classList.add("active");
                restoreSelections();
            });

            /* ================= MENU CATEGORY SELECTION ================= */

            document.querySelectorAll('.menu-card').forEach(card => {
                const category = card.querySelector('h4').innerText.trim();

                if (!card.querySelector('.validation-error-msg')) {
                    const msg = document.createElement('span');
                    msg.className = 'validation-error-msg';
                    card.appendChild(msg);
                }

                const buttons = card.querySelectorAll('button');
                buttons.forEach(btn => {
                    btn.addEventListener('click', () => {
                        const day = getCurrentDay();
                        const week = getCurrentWeek();
                        const activeDayBtn = document.querySelector(".day-tabs button.active");
                        const dateStr = activeDayBtn ? activeDayBtn.dataset.fullDate : "";

                        buttons.forEach(b => b.classList.remove('active'));
                        btn.classList.add('active');

                        if (!menuState[week]) menuState[week] = { "Sun": {}, "Mon": {}, "Tue": {}, "Wed": {}, "Thu": {}, "Fri": {}, "Sat": {} };
                        if (!menuState[week][day]) menuState[week][day] = {};

                        menuState[week][day][category] = btn.innerText.trim();
                        // Also store the date for this day
                        if (dateStr) {
                            menuState[week][day]["_date"] = dateStr;
                        }

                        saveToStorage();
                        validateCard(card);
                    });
                });
            });

            /* ================= DAY SELECTION ================= */

            const dayTabs = document.querySelector(".day-tabs");
            const dayButtons = dayTabs.querySelectorAll("button");

            // Set initial datasets
            dayButtons.forEach(btn => {
                btn.dataset.day = btn.innerText.trim();
            });

            dayTabs.addEventListener("click", function (e) {
                const target = e.target.closest("button");
                if (!target) return;

                dayButtons.forEach(btn => btn.classList.remove("active"));
                target.classList.add("active");

                target.scrollIntoView({ behavior: "smooth", inline: "center" });
                restoreSelections();
            });

            // Navigation arrows
            const prevBtn = document.getElementById("prev-day");
            const nextBtn = document.getElementById("next-day");
            const scrollAmount = 80;

            if (prevBtn) prevBtn.addEventListener("click", () => dayTabs.scrollBy({ left: -scrollAmount, behavior: "smooth" }));
            if (nextBtn) nextBtn.addEventListener("click", () => dayTabs.scrollBy({ left: scrollAmount, behavior: "smooth" }));

            /* ================= INITIAL RESTORE ================= */
            restoreSelections();

            /* ================= PAY NOW VALIDATION ================= */
            const payNowBtn = document.querySelector(".pay-now-btn");
            if (payNowBtn) {
                payNowBtn.addEventListener("click", function (e) {
                    if (!validateAllCards()) {
                        e.preventDefault();
                    }
                });
            }
        });
    </script>
@endsection