<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Meal Box</title>
  <link rel="stylesheet" href="{{ asset('css/popup.css') }}" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>

<div class="overlay">

  <!-- CARD -->
  <div class="meal-card">

    <div class="card-header-flex">
      <h2 class="title">Meal Box</h2>
      <button class="clear-all-btn" onclick="clearAllSelections()">Clear All</button>
    </div>

    <!-- CONTEXT -->
    <div class="order-context-summary">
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

    <div class="day-list" id="day-list-container"></div>
  </div>

  <!-- ================= EDIT MODAL ================= -->
  <div class="edit-modal" id="editModal">
    <div class="edit-modal-content">
      <h3 id="edit-day-title">Edit Menu</h3>

      <div class="edit-options">

        <div class="edit-category">
          <h4>Curries</h4>
          <label><input type="radio" name="curries" value="Paneer Butter Masala"> Paneer Butter Masala</label>
          <label><input type="radio" name="curries" value="Chole Batane"> Chole Batane</label>
          <label><input type="radio" name="curries" value="Mixed Veg Curry"> Mixed Veg Curry</label>
        </div>

        <div class="edit-category">
          <h4>Liquid Items</h4>
          <label><input type="radio" name="liquid" value="Sambar"> Sambar</label>
          <label><input type="radio" name="liquid" value="Charu"> Charu</label>
          <label><input type="radio" name="liquid" value="Rasam"> Rasam</label>
        </div>

        <div class="edit-category">
          <h4>Dal</h4>
          <label><input type="radio" name="dal" value="Dal Tadka"> Dal Tadka</label>
          <label><input type="radio" name="dal" value="Pappu Tomata"> Pappu Tomata</label>
          <label><input type="radio" name="dal" value="Mudha Pappu"> Mudha Pappu</label>
        </div>

        <div class="edit-category">
          <h4>Fry</h4>
          <label><input type="radio" name="fry" value="Potato Fry"> Potato Fry</label>
          <label><input type="radio" name="fry" value="Paneer Fry"> Paneer Fry</label>
          <label><input type="radio" name="fry" value="Bhindi Fry"> Bhindi Fry</label>
        </div>

        <div class="edit-category">
          <h4>Pickles</h4>
          <label><input type="radio" name="pickle" value="Pickle"> Pickle</label>
          <label><input type="radio" name="pickle" value="Mango"> Mango</label>
          <label><input type="radio" name="pickle" value="Magaya"> Magaya</label>
        </div>

      </div>

      <div class="edit-actions">
        <button class="save-btn" onclick="saveMenu()">Save</button>
        <button class="cancel-btn" onclick="closeEditModal()">Cancel</button>
      </div>
    </div>
  </div>

  <!-- FOOTER -->
  <div class="footer">
    <a href="javascript:void(0)" class="submit-btn" id="continue-cart">
      Continue Cart
    </a>
  </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

  let menuState = JSON.parse(localStorage.getItem('vegBowlMenuV3')) || {};
  let context   = JSON.parse(localStorage.getItem('vegBowlContext')) || {};

  let currentWeek = null;
  let currentDay  = null;

  /* ================= CLEAR ALL ================= */
  window.clearAllSelections = function () {
    if (!confirm("Are you sure you want to clear all selections?")) return;
    localStorage.removeItem('vegBowlMenuV3');
    menuState = {};
    renderList();
  };

  /* ================= OPEN EDIT ================= */
  window.openEditModal = function (week, day) {
    currentWeek = week;
    currentDay  = day;

    document.getElementById('edit-day-title').innerText =
      `Edit ${week} - ${day}`;

    const selected = menuState?.[week]?.[day] || {};

    document.querySelectorAll('.edit-options input[type="radio"]').forEach(radio => {
      radio.checked = Object.values(selected).includes(radio.value);
    });

    document.getElementById('editModal').style.display = 'flex';
  };

  /* ================= CLOSE EDIT ================= */
  window.closeEditModal = function () {
    document.getElementById('editModal').style.display = 'none';
  };

  /* ================= SAVE MENU ================= */
  // window.saveMenu = function () {
  //   if (!currentWeek || !currentDay) return;

  //   const checked = document.querySelectorAll('.edit-options input[type="radio"]:checked');

  //   if (!menuState[currentWeek]) menuState[currentWeek] = {};
  //   menuState[currentWeek][currentDay] = {};

  //   checked.forEach((radio, i) => {
  //     menuState[currentWeek][currentDay][`item_${i}`] = radio.value;
  //   });

  //   localStorage.setItem('vegBowlMenuV3', JSON.stringify(menuState));
  //   closeEditModal();
  //   renderList();
  // };
window.saveMenu = function () {
  if (!currentWeek || !currentDay) return;

  const checked = document.querySelectorAll(
    '.edit-options input[type="radio"]:checked'
  );

  if (!menuState[currentWeek]) menuState[currentWeek] = {};

  // ✅ preserve existing date
  const oldValues = Object.values(menuState[currentWeek][currentDay] || {});
  const existingDate = oldValues.find(v => /^\d{4}-\d{2}-\d{2}$/.test(v));

  menuState[currentWeek][currentDay] = {};

  // ✅ add date back first
  if (existingDate) {
    menuState[currentWeek][currentDay]['date'] = existingDate;
  }

  // ✅ add edited items
  checked.forEach((radio, i) => {
    menuState[currentWeek][currentDay][`item_${i}`] = radio.value;
  });

  localStorage.setItem('vegBowlMenuV3', JSON.stringify(menuState));
  closeEditModal();
  renderList();
};

  /* ================= TOTAL CALCULATION (REQUIRED) ================= */
  // function calculateTotals(menuState) {
  //   let totalDays = 0;

  //   for (const week in menuState) {
  //     for (const day in menuState[week]) {
  //       if (['Mon','Tue','Wed','Thu','Fri'].includes(day)) {
  //         totalDays++;
  //       }
  //     }
  //   }

  //   const perDayPrice = context.price_per_day || 0;
  //   const amount = totalDays * perDayPrice;

  //   return { totalDays, amount };
  // }

//   function calculateTotals(menuState) {
//   let totalDays = 0;

//   for (const week in menuState) {
//     for (const day in menuState[week]) {
//       if (['Mon','Tue','Wed','Thu','Fri'].includes(day)) {
//         totalDays++;
//       }
//     }
//   }

//   const perDayPrice = context.price_per_day || 0;
//   const amount = totalDays * perDayPrice;

//   return { totalDays, amount };
// }
function calculateTotals(menuState) {
  let totalDays = 0;

  for (const week in menuState) {
    for (const day in menuState[week]) {
      if (['Mon','Tue','Wed','Thu','Fri'].includes(day)) {
        totalDays++;
      }
    }
  }

  // 🔥 RANDOM PER-DAY PRICE (for demo)
  const randomPerDayPrice = Math.floor(Math.random() * 100) + 50; // 50–150

  const amount = totalDays * randomPerDayPrice;

  return { totalDays, amount };
}


  /* ================= RENDER LIST ================= */
  // function renderList() {
  //   document.getElementById('summary-plan').innerText  = context.plan || "Not Selected";
  //   document.getElementById('summary-month').innerText = context.month || "Not Selected";

  //   const container = document.getElementById('day-list-container');
  //   container.innerHTML = '';

  //   let hasAnySelections = false;

  //   for (const week in menuState) {
  //     const weekDiv = document.createElement('div');
  //     weekDiv.className = 'week-group';
  //     weekDiv.innerHTML = `<h4 class="week-header">${week}</h4>`;

  //     for (const day in menuState[week]) {
  //       const items = Object.values(menuState[week][day]).join(' | ');
  //       if (!items) continue;

  //       hasAnySelections = true;

  //       const row = document.createElement('div');
  //       row.className = 'day-row';
  //       row.innerHTML = `
  //         <div class="day-text">
  //           <span class="day-title">${day}</span>
  //           <p>${items}</p>
  //         </div>
  //         <button class="icon-btn" onclick="openEditModal('${week}','${day}')">
  //           <img src="img/popup.gif">
  //         </button>
  //       `;
  //       weekDiv.appendChild(row);
  //     }

  //     container.appendChild(weekDiv);
  //   }

  //   if (!hasAnySelections) {
  //     container.innerHTML =
  //       '<p style="text-align:center;color:#888">No items selected</p>';
  //   }
  // }
function renderList() {
  document.getElementById('summary-plan').innerText  = context.plan || "Not Selected";
  document.getElementById('summary-month').innerText = context.month || "Not Selected";

  const container = document.getElementById('day-list-container');
  container.innerHTML = '';

  let hasAnySelections = false;

  for (const week in menuState) {
    const weekDiv = document.createElement('div');
    weekDiv.className = 'week-group';
    weekDiv.innerHTML = `<h4 class="week-header">${week}</h4>`;

    for (const day in menuState[week]) {

      // ✅ ADD START
      const values = Object.values(menuState[week][day]);

      // extract date (YYYY-MM-DD)
      let date = values.find(v => /^\d{4}-\d{2}-\d{2}$/.test(v)) || '';

      // remove date from meal items
      const items = values
        .filter(v => v !== date)
        .join(' | ');
      // ✅ ADD END

      if (!items) continue;

      hasAnySelections = true;

      const row = document.createElement('div');
      row.className = 'day-row';
      row.innerHTML = `
        <div class="day-text">
          <span class="day-title">
            ${day} <small style="color:#777">(${date})</small>
          </span>
          <p>${items}</p>
        </div>
        <button class="icon-btn" onclick="openEditModal('${week}','${day}')">
          <img src="img/popup.gif">
        </button>
      `;

      weekDiv.appendChild(row);
    }

    container.appendChild(weekDiv);
  }

  if (!hasAnySelections) {
    container.innerHTML =
      '<p style="text-align:center;color:#888">No items selected</p>';
  }
}

  /* ================= CONTINUE CART (FIXED) ================= */
  document.getElementById('continue-cart').onclick = function (e) {

    e.preventDefault();
    e.stopPropagation();

    if (Object.keys(menuState).length === 0) {
      alert("Please select at least one day's menu before continuing.");
      return false;
    }

    const totals = calculateTotals(menuState);

    fetch("{{ route('cart.store.plan') }}", {
      method: "POST",
      headers: {
        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
        "Accept": "application/json",
        "Content-Type": "application/json"
      },
      body: JSON.stringify({
        plan_key: context.plan_key || '',
        plan_label: context.plan || '',
        items: menuState,
     amount: totals.amount, 
        total_days: totals.totalDays
      })
    })
    .then(res => {
      if (!res.ok) throw new Error("Validation failed");
      return res.json();
    })
    .then(() => {
      window.location.href = "{{ route('cart') }}";
    })
    .catch(err => {
      console.error(err);
      alert("Unable to continue to cart");
    });

    return false;
  };

  renderList();
});
</script>

</body>
</html>
