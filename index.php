<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CV Builder - Create Your Professional Resume</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
  <div class="container">

    <div class="header">
      <h1 class="title"><span class="accent">CV</span> Builder</h1>
      <p class="subtitle">Create a professional resume in minutes</p>
    </div>

    <form action="generate_cv.php" method="POST" enctype="multipart/form-data">

      <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" placeholder="John Doe" required>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" placeholder="john.doe@example.com" required>
        </div>
        <div class="form-group">
          <label for="phone">Phone Number</label>
          <input type="tel" id="phone" name="phone" placeholder="+63 912 345 6789" required>
        </div>
      </div>

      <div class="form-group">
        <label for="address">Address</label>
        <input type="text" id="address" name="address" placeholder="City, Province, Philippines" required>
      </div>

      <div class="form-group">
        <label for="position">Desired Job Position</label>
        <input type="text" id="position" name="position" placeholder="Software Engineer" required>
      </div>

      <div class="form-group">
        <label for="summary">Profile Summary</label>
        <textarea id="summary" name="summary" rows="4" placeholder="Write a brief professional summary..." required></textarea>
      </div>

      <div class="section">
        <h3 class="section-title">Education</h3>
        <div id="education-list"></div>
        <button type="button" class="add-btn" onclick="addEducation()">+ Add Another Education</button>
      </div>

      <div class="section">
        <h3 class="section-title">Work Experience</h3>
        <div id="experience-list"></div>
        <button type="button" class="add-btn" onclick="addExperience()">+ Add Another Experience</button>
      </div>

      <div class="form-group">
        <label for="skills">Skills</label>
        <textarea id="skills" name="skills" rows="4" placeholder="• React, Laravel, Python&#10;• Project Management" required></textarea>
      </div>

      <div class="form-group">
        <label for="profile_picture">Profile Picture</label>
        <input type="file" id="profile_picture" name="profile_picture" accept="image/png, image/jpeg" required>
        <small class="help-text">Recommended: Square image (JPG, PNG), max 2MB</small>
      </div>

      <button type="submit" class="submit-btn">Generate Professional CV</button>

    </form>
  </div>

  <script src="form.js"></script>
</body>
</html>