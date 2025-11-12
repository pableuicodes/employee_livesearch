document.addEventListener('DOMContentLoaded', function() {
  const searchInput = document.getElementById('searchEmployee');
  const suggestions = document.getElementById('suggestions');
  const empNumField = document.getElementById('employeeNumber');
  const clearBtn = document.getElementById('clearBtn');
  let timer;

  searchInput.addEventListener('keyup', function() {
    clearTimeout(timer);
    const query = this.value.trim();
    if (query.length < 1) {
      suggestions.innerHTML = '';
      return;
    }

    // Delay request (debounce) to avoid flooding PHP with queries
    timer = setTimeout(() => {
      fetch(`backend/EmployeeSearch.php?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
          suggestions.innerHTML = '';
          if (data.length === 0) {
            suggestions.innerHTML = '<li style="padding:10px;color:#666;">No matches found</li>';
            return;
          }

          // Show results in dropdown
          data.forEach(item => {
            const li = document.createElement('li');
            li.textContent = item.name;
            li.dataset.empnum = item.empNum;
            li.addEventListener('click', function() {
              searchInput.value = item.name;
              empNumField.value = item.empNum;
              suggestions.innerHTML = '';
            });
            suggestions.appendChild(li);
          });
        })
        .catch(err => console.error('Error:', err));
    }, 300);
  });

  // Clear button
  clearBtn.addEventListener('click', () => {
    searchInput.value = '';
    empNumField.value = '';
    suggestions.innerHTML = '';
  });

  // Hide suggestions if clicking outside
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.container')) {
      suggestions.innerHTML = '';
    }
  });
});
