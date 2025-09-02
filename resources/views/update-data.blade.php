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
  </style>
</head>

<body>
  <div class="admin-container">
    <header class="admin-header">
      <h1>Update Data </h1>
    </header>

    <form class="data-form">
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

       <div class="form-section">
        <h2>Rooms</h2>
        <div class="form-group">
          <label for="room-type">Select Room Type:</label>
          <select id="room-type" name="room_type">
            <option value="">-- Select Room --</option>
            <option value="single">Single Room</option>
            <option value="double">Double Room</option>
            <option value="family">Family Room</option>
          </select>
          <div class="uploadimage">
            <input type="file" id="fileInput" accept="image/*">
            <img id="preview" src="" alt="Image Preview">
          </div>
        </div>
      </div>

      <!-- Food Menu -->
      <div class="form-section">
        <h2>Food Menu</h2>
        <div class="form-group">
          <label for="week">Select Week:</label>
          <select id="week" name="week">
            <option value="">-- Select Week --</option>
            <option value="1">Week 1</option>
            <option value="2">Week 2</option>
            <option value="3">Week 3</option>
            <option value="4">Week 4</option>
          </select>
        </div>

        <div class="form-group">
          <label for="day">Select Day:</label>
          <select id="day" name="day">
            <option value="">-- Select Day --</option>
            <option value="monday">Monday</option>
            <option value="tuesday">Tuesday</option>
            <option value="wednesday">Wednesday</option>
            <option value="thursday">Thursday</option>
            <option value="friday">Friday</option>
            <option value="saturday">Saturday</option>
            <option value="sunday">Sunday</option>
          </select>
        </div>

        <div class="form-group">
          <label for="breakfast">Breakfast:</label>
          <select id="breakfast" name="breakfast[]" multiple>
            <option value="poha">Poha</option>
            <option value="upma">Upma</option>
            <option value="sandwich">Sandwich</option>
            <option value="idli">Idli</option>
          </select>
        </div>

        <div class="form-group">
          <label for="lunch">Lunch:</label>
          <select id="lunch" name="lunch[]" multiple>
            <option value="dal">Dal</option>
            <option value="rice">Rice</option>
            <option value="roti">Roti</option>
            <option value="paneer">Paneer</option>
          </select>
        </div>

        <div class="form-group">
          <label for="dinner">Dinner:</label>
          <select id="dinner" name="dinner[]" multiple>
            <option value="chicken">Chicken</option>
            <option value="biryani">Biryani</option>
            <option value="sabzi">Sabzi</option>
            <option value="chapati">Chapati</option>
          </select>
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
          <label for=""> Name:</label>
          <input type="text" id="hero-button-text" name="hero_button_text" placeholder="Enter Name">
        </div>


        <div class="form-group">
          <label for="testimonial-text">Description:</label>
          <textarea id="testimonial-text" name="testimonial_text" rows="4" placeholder="Write testimonial description"></textarea>
        </div>
      </div>



         <div class="form-section">
        <h2>Footer Section</h2>
        <div class="form-group">
          <label for="hero-title">Address:</label>
          <input type="text" id="hero-title" name="hero_title" placeholder="Address" required>
        </div>
        <div class="form-group">
          <label for="hero-subtitle">Conctact Number:</label>
          <input type="number" id="hero-subtitle" name="hero_subtitle" placeholder="Conctact Number" required>
        </div>
        <div class="form-group">
          <label for=""> Email:</label>
          <input type="email" id="hero-button-text" name="hero_button_text" placeholder="Enter Email">
        </div>

        <h2>Add Socal Media Link:</h2>

         <div class="form-group">
          <label for=""> Facebook:</label>
          <input type="link" id="hero-button-text" name="hero_button_text" placeholder="FaceBook Link">
        </div>



         <div class="form-group">
          <label for=""> Twitter:</label>
          <input type="link" id="hero-button-text" name="hero_button_text" placeholder="Twitter  Link">
        </div>



         <div class="form-group">
          <label for=""> Instagram:</label>
          <input type="link" id="hero-button-text" name="hero_button_text" placeholder="Instgram Link">
        </div>


      </div>








      <button type="submit" class="submit-btn">Save All Data</button>
    </form>







  </div>

  <script>
     document.getElementById("week").addEventListener("change", function () {
      console.log("Selected Week:", this.value);
    });

    document.getElementById("day").addEventListener("change", function () {
      console.log("Selected Day:", this.value);
    });

     document.getElementById("fileInput").addEventListener("change", function (e) {
      const preview = document.getElementById("preview");
      const file = e.target.files[0];
      if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = "block";
      }
    });

     document.getElementById("testimonialImage").addEventListener("change", function (e) {
      const preview = document.getElementById("testimonialPreview");
      const file = e.target.files[0];
      if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = "block";
      }
    });
  </script>
</body>

</html>
