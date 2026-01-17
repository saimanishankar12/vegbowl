<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Monthly Meal Box</title>
  <link rel="stylesheet" href="{{asset('css/popup.css')}}" />
</head>

<body>

  <div class="overlay">

    <!-- Card -->
    <div class="meal-card">

      <div class="card-header-flex">
        <h2 class="title">Meal Box</h2>
        <button class="clear-all-btn" onclick="clearAllSelections()">Clear All</button>
      </div>

      <!-- ORDER CONTEXT SUMMARY -->
      <div class="order-context-summary" id="order-context">
        <div class="context-item">
          <span class="context-label">Plan:</span>
          <span class="context-value" id="summary-plan">--</span>
        </div>
        <div class="context-item">
          <span class="context-label">Month:</span>
          <span class="context-value" id="summary-month">--</span>
        </div>
      </div>

      <p class="subtitle">
        Review your selected menu for each day. You can edit any day's menu by clicking the icon on the right.
      </p>

      <div class="divider"></div>

      <div class="day-list" id="day-list-container">
        <!-- Day Rows will be injected here -->
      </div>
    </div>


    <!-- EDIT MENU MODAL -->
    <div class="edit-modal" id="editModal">
      <div class="edit-modal-content">

        <h3 id="edit-day-title">Edit Menu</h3>

        <div class="edit-options">
          <label><input type="checkbox" value="Paneer Butter Masala"> Paneer Butter Masala</label>
          <label><input type="checkbox" value="Chole Batane"> Chole Batane</label>
          <label><input type="checkbox" value="Mixed Veg Curry"> Mixed Veg Curry</label>
          <label><input type="checkbox" value="Sambar"> Sambar</label>
          <label><input type="checkbox" value="Charu"> Charu</label>
          <label><input type="checkbox" value="Rasam"> Rasam</label>
          <label><input type="checkbox" value="Dal Tadka"> Dal Tadka</label>
          <label><input type="checkbox" value="Pappu Tomata"> Pappu Tomata</label>
          <label><input type="checkbox" value="Mudha Pappu"> Mudha Pappu</label>
          <label><input type="checkbox" value="White Rice"> White Rice</label>
          <label><input type="checkbox" value="Curd"> Curd</label>
          <label><input type="checkbox" value="Pickle"> Pickle</label>
          <label><input type="checkbox" value="Pulka"> Pulka</label>
        </div>

        <div class="edit-actions">
          <button class="save-btn" onclick="saveMenu()">Save</button>
          <button class="cancel-btn" onclick="closeEditModal()">Cancel</button>
        </div>

      </div>
    </div>


    <!-- Submit Button OUTSIDE card -->
    <div class="footer">
      <a href="{{route('cart')}}" class="submit-btn" id="continue-cart">Continue Cart</a>
    </div>

  </div>

  <script>
    let menuState = JSON.parse(localStorage.getItem('vegBowlMenuV3')) || {};
    let context = JSON.parse(localStorage.getItem('vegBowlContext')) || {};
    let currentEditingDay = null;
    let currentEditingWeek = null;

    /* RENDER THE LIST */
    function renderList() {
      // Populate Context Labels
      document.getElementById('summary-plan').innerText = context.plan || "Not Selected";
      document.getElementById('summary-month').innerText = context.month || "Not Selected";

      const container = document.getElementById('day-list-container');
      container.innerHTML = '';

      let hasAnySelections = false;

      // Iterate through weeks in menuState
      for (const week in menuState) {
        const daysInWeek = menuState[week];
        let hasSelectionsInWeek = false;

        // Check if week has any selections
        for (const day in daysInWeek) {
          if (Object.keys(daysInWeek[day]).length > 0) {
            hasSelectionsInWeek = true;
            hasAnySelections = true;
            break;
          }
        }

        if (hasSelectionsInWeek) {
          // Create Week Section
          const weekSection = document.createElement('div');
          weekSection.className = 'week-group';
          weekSection.innerHTML = `<h4 class="week-header">${week}</h4>`;

          const weekDaysList = document.createElement('div');
          weekDaysList.className = 'week-days-list';

          // Render only days with selections
          for (const day in daysInWeek) {
            const selections = daysInWeek[day];
            if (Object.keys(selections).length > 0) {
              const displaySelections = { ...selections };
              const rawDate = displaySelections._date;
              delete displaySelections._date; // Don't show the internal date key as a meal item

              const items = Object.values(displaySelections).join(" | ");

              let datePart = "";
              if (rawDate) {
                const d = new Date(rawDate);
                if (!isNaN(d.getTime())) {
                  datePart = ` - <span style="font-weight:400; color:#666;">${d.toLocaleDateString(undefined, { month: 'short', day: 'numeric' })}</span>`;
                }
              }

              const row = document.createElement('div');
              row.className = 'day-row';
              row.innerHTML = `
                <div class="day-text">
                  <span class="day-title">${day}${datePart}</span>
                  <p>${items}</p>
                </div>
                <button class="icon-btn" onclick="openEditModal('${week}', '${day}')">
                  <img src="img/popup.gif">
                </button>
              `;
              weekDaysList.appendChild(row);
            }
          }

          weekSection.appendChild(weekDaysList);
          container.appendChild(weekSection);
        }
      }

      if (!hasAnySelections) {
        container.innerHTML = '<p style="text-align:center; color:#888; margin-top:20px;">No items selected yet. Please go back to the menu.</p>';
      }
    }

    /* Clear All Selections */
    function clearAllSelections() {
      if (confirm("Are you sure you want to clear all your meal selections, including plan and month? This cannot be undone.")) {
        menuState = {};
        context = {};
        localStorage.removeItem('vegBowlMenuV3');
        localStorage.removeItem('vegBowlContext');
        renderList();
      }
    }

    /* Open modal & load existing menu */
    function openEditModal(week, day) {
      currentEditingDay = day;
      currentEditingWeek = week;
      document.getElementById('edit-day-title').innerText = `Edit ${week} - ${day}`;

      const dayData = (menuState[week] && menuState[week][day]) ? menuState[week][day] : {};
      const selectedStrings = Object.values(dayData);

      document.querySelectorAll('.edit-options input').forEach(cb => {
        cb.checked = selectedStrings.includes(cb.value);
      });

      document.getElementById('editModal').style.display = 'flex';
    }

    /* Close modal */
    function closeEditModal() 
     {
      document.getElementById('editModal').style.display = 'none';
    }

    /* Save menu */
    function saveMenu() {
      const selected = [];
      document.querySelectorAll('.edit-options input:checked').forEach(cb => selected.push(cb.value));

      if (selected.length ==="") {
        alert("Please select at least one menu item");
        return;
      }

      if (!menuState[currentEditingWeek]) menuState[currentEditingWeek] = {};
      menuState[currentEditingWeek][currentEditingDay] = {};

      selected.forEach((val, index) => {
        menuState[currentEditingWeek][currentEditingDay][`item${index}`] = val;
      });

      localStorage.setItem('vegBowlMenuV3', JSON.stringify(menuState));
      renderList();
      closeEditModal();
    }

    /* Validation on Continue */
    document.getElementById('continue-cart').addEventListener('click', function (e)
     {
      let allValid = false;
      for (let week in menuState) {
        for (let day in menuState[week]) {
          if (Object.keys(menuState[week][day]).length > 0) {
            allValid = true;
            break;
          }
        }
        if (allValid) break;
      }

      if (!allValid) 
      {
        alert("Please select at least one day's menu before continuing.");
      } else {
        window.location.href = "shopping.html";
      }
    });

    /* INITIAL LOAD */
    renderList();
  </script>


</body>

</html>