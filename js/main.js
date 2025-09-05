// File: js/main.js

// Why: Auto-filling Day reduces manual errors and speeds up entry offline.
document.addEventListener('DOMContentLoaded', () => {
  const dateInput = document.querySelector('input[name="date"]');
  const dayInput  = document.querySelector('input[name="day"]');

  const dayNames = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];

  const formatYYYYMMDD = (d) => {
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${day}`;
  };

  const fillDay = () => {
    if (!dateInput || !dayInput || !dateInput.value) return;
    const d = new Date(dateInput.value + 'T00:00:00');
    if (!isNaN(d)) dayInput.value = dayNames[d.getDay()];
  };

  // Default to today when empty to speed up entry.
  if (dateInput && !dateInput.value) {
    const today = new Date();
    dateInput.value = formatYYYYMMDD(today);
  }

  fillDay();
  dateInput?.addEventListener('change', fillDay);
});
