<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Employee Search</title>
<style>
body {
  font-family: "Segoe UI", Roboto, sans-serif;
  background: #f3f6fa;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

.container {
  background: #fff;
  padding: 30px 40px;
  border-radius: 15px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  width: 450px;
  position: relative;
}

label {
  font-size: 18px;
  font-weight: 500;
  margin-bottom: 8px;
  display: block;
}

input[type="text"] {
  width: 100%;
  padding: 10px 12px;
  font-size: 16px;
  border-radius: 8px;
  border: 2px solid #444;
  margin-bottom: 15px;
}

input[readonly] {
  background: #f0f0f0;
}

#results {
  border: 1px solid #ccc;
  border-radius: 8px;
  max-height: 180px;
  overflow-y: auto;
  background: #fff;
  position: absolute;
  width: 410px;
  display: none;
  z-index: 999;
}

#results div {
  padding: 10px;
  cursor: pointer;
}

#results div:hover {
  background-color: #0078D7;
  color: white;
}

button {
  background-color: #005baa;
  color: white;
  border: none;
  padding: 10px 18px;
  border-radius: 8px;
  font-size: 16px;
  cursor: pointer;
  margin-top: 10px;
}
</style>
</head>
<body>
<div class="container">
  <label for="searchEmployee">Search Employee:</label>
  <input type="text" id="searchEmployee" placeholder="Type a name...">
  <div id="results"></div>

  <label for="empNumber">Employee Number:</label>
  <input type="text" id="empNumber" readonly>

  <button id="clearBtn">Clear Fields</button>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const searchBox = document.getElementById("searchEmployee");
  const resultsBox = document.getElementById("results");
  const empNumberField = document.getElementById("empNumber");
  const clearBtn = document.getElementById("clearBtn");
  let typingTimer;

  // 🔍 Show results as you type
  searchBox.addEventListener("input", function() {
    clearTimeout(typingTimer);
    const query = this.value.trim();

    if (query.length === 0) {
      resultsBox.style.display = "none";
      return;
    }

    typingTimer = setTimeout(() => {
      const xhr = new XMLHttpRequest();
      xhr.open("POST", "backend/search.php", true);
      xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
      xhr.onload = function() {
        if (this.status === 200) {
          resultsBox.innerHTML = this.responseText;
          resultsBox.style.display = "block";
        }
      };
      xhr.send("query=" + encodeURIComponent(query));
    }, 200); // small delay to prevent too many requests
  });

  // 🧩 Select a result
  resultsBox.addEventListener("click", function(e) {
    if (e.target && e.target.dataset.empnum) {
      searchBox.value = e.target.textContent;
      empNumberField.value = e.target.dataset.empnum;
      resultsBox.style.display = "none";
    }
  });

  // 🧹 Clear Fields
  clearBtn.addEventListener("click", () => {
    searchBox.value = "";
    empNumberField.value = "";
    resultsBox.style.display = "none";
  });
});
</script>
</body>
</html>
