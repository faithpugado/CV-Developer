<?php

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$position = trim($_POST['position'] ?? '');
$summary = trim($_POST['summary'] ?? '');
$skills = trim($_POST['skills'] ?? '');
$degrees = $_POST['degree'] ?? [];
$school = $_POST['school'] ?? [];
$edu_starts = $_POST['edu_start'] ?? [];
$edu_ends = $_POST['edu_end'] ?? [];
$edu_details = $_POST['edu_details'] ?? [];
$educations = [];

foreach ($degrees as $i => $degree) {
  $educations[] = [
    'degree' => trim($degree),
    'school' => trim($schools[$i]     ?? ''),
    'edu_start' => trim($edu_starts[$i]  ?? ''),
    'edu_end' => trim($edu_ends[$i]    ?? ''),
    'edu_detail' => trim($edu_details[$i] ?? ''),
  ];
}

$job_titles  = $_POST['job_title'] ?? [];
$companies   = $_POST['company'] ?? [];
$exp_starts  = $_POST['exp_start'] ?? [];
$exp_ends    = $_POST['exp_end'] ?? [];
$exp_details = $_POST['exp_details'] ?? [];

$experiences = [];
foreach ($job_titles as $i => $job_title) {
  $experiences[] = [
    'job_title' => trim($job_title),
    'company' => trim($companies[$i] ?? ''),
    'exp_start' => trim($exp_starts[$i] ?? ''),
    'exp_end' => trim($exp_ends[$i] ?? ''),
    'exp_detail' => trim($exp_details[$i] ?? ''),
  ];
}

$profilePicture = '';
$uploadDir = './uploads/';

if (!is_dir($uploadDir)) {
  mkdir($uploadDir, 0755, true);
}

if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === 0) {
  $fileTmpPath = $_FILES['profile_picture']['tmp_name'];
  $fileName    = basename($_FILES['profile_picture']['name']);
  $fileSize    = $_FILES['profile_picture']['size'];
  $fileType    = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
  $allowedTypes = ['jpg', 'jpeg', 'png'];

  if (in_array($fileType, $allowedTypes) && $fileSize < 2 * 1024 * 1024) {
    $newFileName = 'profile_' . time() . '.' . $fileType;
    $destPath    = $uploadDir . $newFileName;
    if (move_uploaded_file($fileTmpPath, $destPath)) {
      $profilePicture = $destPath;
    }
  }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($name) ?> - CV</title>
  <link rel="stylesheet" href="cv_style.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>
  <div class="cv-container">

    <div class="cv-group framed">
      <div class="profile-group">
        <?php if ($profilePicture): ?>
          <img src="<?= htmlspecialchars($profilePicture) ?>" alt="Profile Picture" class="profile-pic">
        <?php endif; ?>
        <div class="name">
          <h1><?= htmlspecialchars($name) ?></h1>
        </div>
        <p class="job-title"><?= htmlspecialchars($position) ?></p>
      </div>
    </div>

    <div class="cv-group">
      <div class="education-group">
        <div class="title-group">
          <h3>EDUCATION</h3>
          <div class="center-line wide"></div>
        </div>

        <div class="timeline">
          <?php foreach ($educations as $edu): ?>
          <div class="timeline-item">
            <p style="font-size:11px;"><strong><?= htmlspecialchars($edu['degree']) ?></strong></p>
            <div class="category-date">
              <p><em><?= htmlspecialchars($edu['school']) ?></em></p>
              <?php if ($edu['edu_start'] || $edu['edu_end']): ?>
              <div class="date">
                <p><?= htmlspecialchars($edu['edu_start']) ?> – <?= htmlspecialchars($edu['edu_end']) ?></p>
              </div>
              <?php endif; ?>
            </div>
            <?php if ($edu['edu_detail']): ?>
            <div class="details">
              <p><?= nl2br(htmlspecialchars($edu['edu_detail'])) ?></p>
            </div>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="cv-group framed">
      <div class="contact-group">
        <div class="title-group">
          <h3>CONTACT</h3>
          <div class="center-line"></div>
        </div>
        <div class="icon-group">
          <img width="15" height="15" src="https://img.icons8.com/fluency-systems-regular/48/email--v1.png" alt="email">
          <p><?= htmlspecialchars($email) ?></p>
        </div>
        <div class="icon-group">
          <img id="phone_img" width="15" height="15" src="https://img.icons8.com/ios/100/phone--v1.png" alt="phone">
          <p><?= htmlspecialchars($phone) ?></p>
        </div>
        <div class="icon-group">
          <img width="15" height="15" src="https://img.icons8.com/forma-thin/24/marker.png" alt="address">
          <p><?= htmlspecialchars($address) ?></p>
        </div>
      </div>

      <div class="about-group">
        <div class="title-group">
          <h3>ABOUT</h3>
          <div class="center-line"></div>
        </div>
        <p><?= nl2br(htmlspecialchars($summary)) ?></p>
      </div>

      <div class="skills-group">
        <div class="title-group">
          <h3>SKILLS</h3>
          <div class="center-line"></div>
        </div>
        <p><?= nl2br(htmlspecialchars($skills)) ?></p>
      </div>
    </div>

    <div class="cv-group">
      <div class="experience-group">
        <div class="title-group">
          <h3>EXPERIENCE</h3>
          <div class="center-line wide"></div>
        </div>

        <div class="timeline">
          <?php foreach ($experiences as $exp): ?>
          <div class="timeline-item">
            <p style="font-size:11px;"><strong><?= htmlspecialchars($exp['job_title']) ?></strong></p>
            <div class="category-date">
              <p><em><?= htmlspecialchars($exp['company']) ?></em></p>
              <div class="date">
                <p><?= htmlspecialchars($exp['exp_start']) ?> – <?= htmlspecialchars($exp['exp_end']) ?></p>
              </div>
            </div>
            <?php if ($exp['exp_detail']): ?>
            <div class="details">
              <p><?= nl2br(htmlspecialchars($exp['exp_detail'])) ?></p>
            </div>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="references-group">
        <div class="title-group">
          <h3>REFERENCES</h3>
          <div class="center-line wide"></div>
        </div>
        <p>References available upon request.</p>
      </div>
    </div>

  </div>
</body>
</html>