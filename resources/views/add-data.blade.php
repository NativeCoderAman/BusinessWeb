<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 100vh;
    }

    .admin-container {
      max-width: 1100px;
      margin: 0 auto;
      background: white;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      padding: 30px;
    }

    .admin-header {
      background: #2c3e50;
      color: white;
      padding: 30px;
      text-align: center;
      border-radius: 15px;
      margin-bottom: 30px;
    }

    .admin-header h1 {
      font-size: 2.2rem;
      font-weight: 700;
    }

    .form-section {
      margin-bottom: 40px;
    }

    .form-section h2 {
      color: #2c3e50;
      font-size: 1.8rem;
      margin-bottom: 20px;
      text-align: center;
      position: relative;
    }

    .form-section h2::after {
      content: '';
      position: absolute;
      bottom: -8px;
      left: 50%;
      transform: translateX(-50%);
      width: 70px;
      height: 4px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border-radius: 2px;
    }

    .data-form {
      background: #f8f9fa;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
      margin-bottom: 30px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      color: #2c3e50;
      font-weight: 600;
      font-size: 1rem;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 12px;
      border: 2px solid #e1e8ed;
      border-radius: 10px;
      font-size: 1rem;
      transition: all 0.3s ease;
      background: white;
    }

    .form-group select[multiple] {
      height: 120px;
      overflow-y: auto;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: #667eea;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
      transform: translateY(-2px);
    }

    .submit-btn {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border: none;
      padding: 15px 40px;
      border-radius: 50px;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      display: block;
      margin: 20px auto 0 auto;
    }

    .submit-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
    }

    .uploadimage {
      width: 200px;
      height: 200px;
      border: 2px dashed #555;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      cursor: pointer;
      position: relative;
      overflow: hidden;
      margin-top: 10px;
    }

    .uploadimage input[type="file"] {
      opacity: 0;
      position: absolute;
      width: 100%;
      height: 100%;
      cursor: pointer;
    }

    .uploadimage img {
      max-width: 100%;
      max-height: 100%;
      object-fit: cover;
      display: none;
    }

    .rooms-table-container {
      overflow-x: auto;
      background: white;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
      padding: 20px;
    }

    .rooms-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      font-size: 0.95rem;
    }

    .rooms-table thead {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
    }

    .rooms-table th,
    .rooms-table td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #e1e8ed;
    }

    .rooms-table th {
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.85rem;
      letter-spacing: 1px;
    }

    .rooms-table tbody tr {
      transition: all 0.3s ease;
    }

    .rooms-table tbody tr:hover {
      background-color: #f8f9fa;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .rooms-table tbody tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    .rooms-table tbody tr:nth-child(even):hover {
      background-color: #f0f0f0;
    }

    .add-btn {
      background: #0a1544ff;
      color: white;
      border: none;
      padding: 8px 16px;
      border-radius: 20px;
      font-size: 0.9rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      min-width: 80px;
    }

    .add-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(40, 167, 69, 0.4);
    }

    .loading-spinner {
      text-align: center;
      padding: 40px;
      color: #667eea;
      font-size: 1.1rem;
    }

    .error-message {
      background: #f8d7da;
      color: #721c24;
      padding: 15px;
      border-radius: 10px;
      margin: 20px 0;
      border: 1px solid #f5c6cb;
    }

    .room-status {
      display: inline-block;
      padding: 4px 8px;
      border-radius: 12px;
      font-size: 0.8rem;
      font-weight: 600;
    }

    .status-available {
      background: #d4edda;
      color: #155724;
    }

    .status-partial {
      background: #fff3cd;
      color: #856404;
    }

    .status-full {
      background: #f8d7da;
      color: #721c24;
    }

    footer {
      background: #2c3e50;
      color: white;
      padding: 30px;
      margin-top: 40px;
      border-radius: 15px;
    }

    footer h3 {
      margin-bottom: 15px;
      font-size: 1.4rem;
    }

    footer p,
    footer a {
      margin-bottom: 8px;
      color: #ddd;
      font-size: 0.95rem;
      text-decoration: none;
      display: block;
    }

    footer a:hover {
      color: white;
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .rooms-table-container {
        padding: 10px;
      }

      .rooms-table {
        font-size: 0.8rem;
      }

      .rooms-table th,
      .rooms-table td {
        padding: 8px 10px;
      }

      .add-btn {
        padding: 6px 12px;
        font-size: 0.8rem;
      }
    }
  </style>
</head>

<body>
  <div class="admin-container">
    <header class="admin-header">
      <h1>Add Data</h1>
    </header>

    <form class="data-form">
      <!-- Hero Section -->
      <div class="form-section">
        <h2>Hero Section</h2>
        <div class="form-group">
          <label for="hero-title">Main Title:</label>
          <input type="text" id="hero-title" name="hero_title" placeholder="Enter main title" required>
        </div>
        <div class="form-group">
          <label for="hero-subtitle">Subtitle:</label>
          <input type="text" id="hero-subtitle" name="hero_subtitle" placeholder="Enter subtitle" required>
        </div>
        <div class="form-group">
          <label for="hero-button-text">Button Text:</label>
          <input type="text" id="hero-button-text" name="hero_button_text" placeholder="Enter button text">
        </div>
      </div>

      <!-- Rooms Section -->
      <div class="form-section">
        <h2>Rooms </h2>
        <div class="rooms-table-container">
          <div id="loadingSpinner" class="loading-spinner">
            <p>Loading rooms data...</p>
          </div>
          <div id="roomsContainer"></div>
        </div>
      </div>

      <div class="form-section">
        <h2>Food Menu</h2>
        <div class="form-group">
          <label for="week">Select Week:</label>
          <select id="week" name="week" onchange="getmenu()">
            <option value="">-- Select Week --</option>
            <option value="1">Week 1</option>
            <option value="2">Week 2</option>
            <option value="3">Week 3</option>
            <option value="4">Week 4</option>
          </select>

          <div id="foodtable"></div>

        </div>







      </div>

      <div class="form-section">
        <h2>Testimonials</h2>
        <div class="form-group">
          <label>Upload Image:</label>
          <div class="uploadimage">
            <input type="file" id="testimonialImage" accept="image/*">
            <img id="testimonialPreview" src="" alt="Image Preview">
          </div>
        </div>

        <div class="form-group">
          <label for="testimonial-name">Name:</label>
          <input type="text" id="testimonial-name" name="testimonial_name" placeholder="Enter Name">
        </div>

        <div class="form-group">
          <label for="testimonial-text">Description:</label>
          <textarea id="testimonial-text" name="testimonial_text" rows="4" placeholder="Write testimonial description"></textarea>
        </div>
      </div>

      <!-- Footer Section -->
      <div class="form-section">
        <h2>Footer Section</h2>
        <div class="form-group">
          <label for="footer-address">Address:</label>
          <input type="text" id="footer-address" name="footer_address" placeholder="Address" required>
        </div>
        <div class="form-group">
          <label for="footer-contact">Contact Number:</label>
          <input type="number" id="footer-contact" name="footer_contact" placeholder="Contact Number" required>
        </div>
        <div class="form-group">
          <label for="footer-email">Email:</label>
          <input type="email" id="footer-email" name="footer_email" placeholder="Enter Email">
        </div>

        <h2>Add Social Media Links:</h2>

        <div class="form-group">
          <label for="facebook-link">Facebook:</label>
          <input type="url" id="facebook-link" name="facebook_link" placeholder="Facebook Link">
        </div>

        <div class="form-group">
          <label for="twitter-link">Twitter:</label>
          <input type="url" id="twitter-link" name="twitter_link" placeholder="Twitter Link">
        </div>

        <div class="form-group">
          <label for="instagram-link">Instagram:</label>
          <input type="url" id="instagram-link" name="instagram_link" placeholder="Instagram Link">
        </div>
      </div>

      <button type="submit" class="submit-btn">Save All Data</button>
    </form>
  </div>

  <!-- <script>
    // Event listeners for form elements
    document.getElementById("week").addEventListener("change", function () {
      console.log("Selected Week:", this.value);
    });

    document.getElementById("day").addEventListener("change", function () {
      console.log("Selected Day:", this.value);
    });

    document.getElementById("testimonialImage").addEventListener("change", function (e) {
      const preview = document.getElementById("testimonialPreview");
      const file = e.target.files[0];
      if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = "block";
      }
    });

    // Function to determine room status
    function getRoomStatus(totalBeds, bookedBeds) {
      const availableBeds = totalBeds - bookedBeds;
      if (availableBeds === totalBeds) {
        return { status: 'Available', class: 'status-available' };
      } else if (availableBeds > 0) {
        return { status: 'Partial', class: 'status-partial' };
      } else {
        return { status: 'Full', class: 'status-full' };
      }
    }

     function handleAddRoom(roomId, roomNumber) {
      console.log(`Add button clicked for Room ID: ${roomId}, Room Number: ${roomNumber}`);
      // Add your logic here for what happens when Add button is clicked
      alert(`Adding room ${roomNumber} with ID: ${roomId}`);
    }

     async function fetchRooms() {
      const loadingSpinner = document.getElementById("loadingSpinner");
      const container = document.getElementById("roomsContainer");

      try {
        loadingSpinner.style.display = "block";
        
        const response = await fetch("https://cdevops.mysmartpg.com/api/property/rooms", {
          method: "GET",
          headers: {
            "X-AUTH-TOKEN": "$2y$10$hRl6DkaAco.SILPrgFwhfehkNXNT4PlHVC6YGE8kk73fDalFEVPhi",
            "Content-Type": "application/json"
          }
        });

        const result = await response.json();
        console.log("Full API Response:", result);

        const rooms = result.data;
        
        loadingSpinner.style.display = "none";

        if (!rooms || rooms.length === 0) {
          container.innerHTML = `
            <div class="error-message">
              <p>No rooms found.</p>
            </div>
          `;
          return;
        }

         let tableHTML = `
          <table class="rooms-table">
            <thead>
              <tr>
                <th>Room Number</th>
                <th>Room Type</th>
                <th>Total Beds</th>
                <th>Booked Beds</th>
                <th>Available Beds</th>
                <th>Status</th>
                <th>Monthly Rent</th>
                <th>Annual Rent</th>
                <th>Food Charge</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
        `;

        rooms.forEach(room => {
          const availableBeds = room.total_beds - room.booked_beds;
          const roomStatus = getRoomStatus(room.total_beds, room.booked_beds);
          
          tableHTML += `
            <tr>
              <td><strong>${room.room_number}</strong></td>
              <td>${room.room_type}</td>
              <td>${room.total_beds}</td>
              <td>${room.booked_beds}</td>
              <td>${availableBeds}</td>
              <td>
                <span class="room-status ${roomStatus.class}">
                  ${roomStatus.status}
                </span>
              </td>
              <td>₹${parseInt(room.monthly_rent).toLocaleString('en-IN')}</td>
              <td>₹${parseInt(room.annual_rent).toLocaleString('en-IN')}</td>
              <td>₹${room.food_charge_monthly || 0}</td>
              <td>
                <button 
                  class="add-btn" 
                  onclick="handleAddRoom(${room.id}, '${room.room_number}')"
                  ${availableBeds <= 0 ? 'disabled' : ''}
                >
                  ${availableBeds <= 0 ? 'Full' : 'Add'}
                </button>
              </td>
            </tr>
          `;
        });

        tableHTML += `
            </tbody>
          </table>
        `;

        container.innerHTML = tableHTML;

      } catch (error) {
        loadingSpinner.style.display = "none";
        console.error("Error fetching rooms:", error);
        
        container.innerHTML = `
          <div class="error-message">
            <p><strong>Error loading rooms:</strong> ${error.message}</p>
            <p>Please check your internet connection and try again.</p>
          </div>
        `;
      }
    }

     document.addEventListener('DOMContentLoaded', function() {
      fetchRooms();
    });

     document.querySelector('.data-form').addEventListener('submit', function(e) {
      e.preventDefault();
      console.log('Form submitted');
      alert('Form data would be saved here!');
    });
  </script> -->



  <!-- <script>
    // Event listeners for form elements
    document.getElementById("week").addEventListener("change", function () {
      console.log("Selected Week:", this.value);
    });

    document.getElementById("day").addEventListener("change", function () {
      console.log("Selected Day:", this.value);
    });

    document.getElementById("testimonialImage").addEventListener("change", function (e) {
      const preview = document.getElementById("testimonialPreview");
      const file = e.target.files[0];
      if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = "block";
      }
    });

    // Function to determine room status
    function getRoomStatus(totalBeds, bookedBeds) {
      const availableBeds = totalBeds - bookedBeds;
      if (availableBeds === totalBeds) {
        return { status: 'Available', class: 'status-available' };
      } else if (availableBeds > 0) {
        return { status: 'Partial', class: 'status-partial' };
      } else {
        return { status: 'Full', class: 'status-full' };
      }
    }

     function handleAddRoom(roomId, roomNumber) {
      console.log(`Add button clicked for Room ID: ${roomId}, Room Number: ${roomNumber}`);
      // Add your logic here for what happens when Add button is clicked
      alert(`Adding room ${roomNumber} with ID: ${roomId}`);
    }

     async function fetchRooms() {
      const loadingSpinner = document.getElementById("loadingSpinner");
      const container = document.getElementById("roomsContainer");

      try {
        loadingSpinner.style.display = "block";
        
        const response = await fetch("https://cdevops.mysmartpg.com/api/property/rooms", {
          method: "GET",
          headers: {
            "X-AUTH-TOKEN": "$2y$10$hRl6DkaAco.SILPrgFwhfehkNXNT4PlHVC6YGE8kk73fDalFEVPhi",
            "Content-Type": "application/json"
          }
        });

        const result = await response.json();
        console.log("Full API Response:", result);

        const rooms = result.data;
        
        loadingSpinner.style.display = "none";

        if (!rooms || rooms.length === 0) {
          container.innerHTML = `
            <div class="error-message">
              <p>No rooms found.</p>
            </div>
          `;
          return;
        }

         let tableHTML = `
          <table class="rooms-table">
            <thead>
              <tr>
                <th>Room Number</th>
                <th>Room Type</th>
                <th>Total Beds</th>
                <th>Booked Beds</th>
                <th>Available Beds</th>
                <th>Status</th>
                <th>Monthly Rent</th>
                <th>Annual Rent</th>
                <th>Food Charge</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
        `;

        rooms.forEach(room => {
          const availableBeds = room.total_beds - room.booked_beds;
          const roomStatus = getRoomStatus(room.total_beds, room.booked_beds);
          
          tableHTML += `
            <tr>
              <td><strong>${room.room_number}</strong></td>
              <td>${room.room_type}</td>
              <td>${room.total_beds}</td>
              <td>${room.booked_beds}</td>
              <td>${availableBeds}</td>
              <td>
                <span class="room-status ${roomStatus.class}">
                  ${roomStatus.status}
                </span>
              </td>
              <td>₹${parseInt(room.monthly_rent).toLocaleString('en-IN')}</td>
              <td>₹${parseInt(room.annual_rent).toLocaleString('en-IN')}</td>
              <td>₹${room.food_charge_monthly || 0}</td>
              <td>
                <button 
                  class="add-btn" 
                  onclick="handleAddRoom(${room.id}, '${room.room_number}')"
                  ${availableBeds <= 0 ? 'disabled' : ''}
                >
                  ${availableBeds <= 0 ? 'Full' : 'Add'}
                </button>
              </td>
            </tr>
          `;
        });

        tableHTML += `
            </tbody>
          </table>
        `;

        container.innerHTML = tableHTML;

      } catch (error) {
        loadingSpinner.style.display = "none";
        console.error("Error fetching rooms:", error);
        
        container.innerHTML = `
          <div class="error-message">
            <p><strong>Error loading rooms:</strong> ${error.message}</p>
            <p>Please check your internet connection and try again.</p>
          </div>
        `;
      }
    }

     document.addEventListener('DOMContentLoaded', function() {
      fetchRooms();
    });

     document.querySelector('.data-form').addEventListener('submit', function(e) {
      e.preventDefault();
      console.log('Form submitted');
      alert('Form data would be saved here!');
    });
  </script> -->



<script>
  document.getElementById("week").addEventListener("change", function () {
    console.log("Selected Week:", this.value);
  });

  document.getElementById("testimonialImage").addEventListener("change", function (e) {
    const preview = document.getElementById("testimonialPreview");
    const file = e.target.files[0];
    if (file) {
      preview.src = URL.createObjectURL(file);
      preview.style.display = "block";
    }
  });

  function handleAddRoom(roomId, roomNumber) {
    console.log(`Add button clicked for Room ID: ${roomId}, Room Number: ${roomNumber}`);
    alert(`Adding room ${roomNumber} with ID: ${roomId}`);
  }

  async function fetchRooms() {
    const loadingSpinner = document.getElementById("loadingSpinner");
    const container = document.getElementById("roomsContainer");

    try {
      loadingSpinner.style.display = "block";

      const response = await fetch("https://cdevops.mysmartpg.com/api/property/rooms", {
        method: "GET",
        headers: {
          "X-AUTH-TOKEN": "$2y$10$hRl6DkaAco.SILPrgFwhfehkNXNT4PlHVC6YGE8kk73fDalFEVPhi",
          "Content-Type": "application/json",
        },
      });

      const result = await response.json();
      console.log("Full API Response:", result);

      const rooms = result.data;
      loadingSpinner.style.display = "none";

      if (!rooms || rooms.length === 0) {
        container.innerHTML = `
          <div class="error-message">
            <p>No rooms found.</p>
          </div>
        `;
        return;
      }

      let tableHTML = `
        <table class="rooms-table" border="1" cellpadding="8" cellspacing="0">
          <thead>
            <tr>
              <th>Room Number</th>
              <th>Room Type</th>
              <th>Total Beds</th>
              <th>Booked Beds</th>
              <th>Available Beds</th>
              <th>Monthly Rent</th>
              <th>Annual Rent</th>
              <th>Food Charge</th>
              <th>Room Image</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
      `;

      rooms.forEach((room) => {
        const availableBeds = room.total_beds - room.booked_beds;

        // ✅ Agar images array khali nahi hai to first image lo
        let imageHTML = "No Image";
        if (room.images && room.images.length > 0) {
          imageHTML = `<img src="${room.images[0]}" alt="Room ${room.room_number}" width="80" height="60" style="border-radius:5px;"/>`;
        }

        tableHTML += `
          <tr>
            <td><strong>${room.room_number}</strong></td>
            <td>${room.room_type || "—"}</td>
            <td>${room.total_beds}</td>
            <td>${room.booked_beds}</td>
            <td>${availableBeds}</td>
            <td>₹${parseInt(room.monthly_rent).toLocaleString("en-IN")}</td>
            <td>₹${parseInt(room.annual_rent).toLocaleString("en-IN")}</td>
            <td>₹${room.food_charge_monthly || 0}</td>
            <td>${imageHTML}</td>
            <td>
              <button 
                class="add-btn" 
                onclick="handleAddRoom(${room.id}, '${room.room_number}')">
                Add
              </button>
            </td>
          </tr>
        `;
      });

      tableHTML += `
          </tbody>
        </table>
      `;

      container.innerHTML = tableHTML;
    } catch (error) {
      loadingSpinner.style.display = "none";
      console.error("Error fetching rooms:", error);

      container.innerHTML = `
        <div class="error-message">
          <p><strong>Error loading rooms:</strong> ${error.message}</p>
          <p>Please check your internet connection and try again.</p>
        </div>
      `;
    }
  }

  document.addEventListener("DOMContentLoaded", function () {
    fetchRooms();
  });

  document.querySelector(".data-form").addEventListener("submit", function (e) {
    e.preventDefault();
    console.log("Form submitted");
    alert("Form data would be saved here!");
  });
</script>

<script>
  const getmenu = async () => {
    const weekvalue = document.getElementById("week").value;
    const week = Number(weekvalue);
    console.log("Selected Week:", week);

    const url = await fetch(`https://cdevops.mysmartpg.com/api/property/menu/byWeek/${week}`, {
      method: "GET",
      headers: {
        "X-AUTH-TOKEN": "$2y$10$hRl6DkaAco.SILPrgFwhfehkNXNT4PlHVC6YGE8kk73fDalFEVPhi",
        "Content-Type": "application/json"
      }
    });

    const response = await url.json();
    console.log("Menu Response:", response.data);

    const menudata = response.data;
    const table = document.getElementById("foodtable");

    if (!menudata || menudata.length === 0) {
      table.innerHTML = "<p>No menu available for this week</p>";
      return;
    }

    let tableHtml = `
    <table class="rooms-table" border="1" cellpadding="5" cellspacing="0">
      <thead>
        <tr>
          <th>Day</th>
          <th>Breakfast</th>
          <th>Lunch</th>
          <th>Brunch</th>
          <th>Dinner</th>
          <th>Action</th>   
        </tr>
      </thead>
      <tbody>
    `;

    menudata.forEach(dayMenu => {
      const breakfastItems = dayMenu.menu?.Breakfast?.items?.join(", ") || "—";
      const lunchItems = dayMenu.menu?.Lunch?.items?.join(", ") || "—";
      const brunchItems = dayMenu.menu?.Brunch?.items?.join(", ") || "—";
      const dinnerItems = dayMenu.menu?.Dinner?.items?.join(", ") || "—";

      tableHtml += `
      <tr>
        <td>${dayMenu.day}</td>
        <td>${breakfastItems}</td>
        <td>${lunchItems}</td>
        <td>${brunchItems}</td>
        <td>${dinnerItems}</td>
        <td><button onclick="handleAdd('${dayMenu.day}')"class="add-btn">Add</button></td>
      </tr>
      `;
    });

    tableHtml += `</tbody></table>`;
    table.innerHTML = tableHtml;
  };

   function handleAdd(day) {
    alert("Add button clicked for " + day);
   }
</script>


<script>




</script>


</body>

</html>