var eduCount = 0;
var expCount = 0;

function addEducation() {
  eduCount++;

  var html = '<div class="entry-card" id="edu-' + eduCount + '">'
    + '<div class="entry-header">'
    + '<span class="entry-label">Entry ' + eduCount + '</span>'
    + '<button type="button" class="remove-btn" onclick="document.getElementById(\'edu-' + eduCount + '\').remove()">Remove</button>'
    + '</div>'
    + '<div class="form-group"><label>Degree</label>'
    + '<input type="text" name="degree[]" placeholder="Bachelor of Science in Computer Science" required></div>'
    + '<div class="form-group"><label>School / University</label>'
    + '<input type="text" name="school[]" placeholder="University of the Philippines" required></div>'
    + '<div class="form-row">'
    + '<div class="form-group"><label>Date Started</label>'
    + '<input type="text" name="edu_start[]" placeholder="June 2020" required></div>'
    + '<div class="form-group"><label>Date Ended</label>'
    + '<input type="text" name="edu_end[]" placeholder="May 2024" required></div>'
    + '</div>'
    + '<div class="form-group"><label>Achievements / Details</label>'
    + '<textarea name="edu_details[]" rows="3" placeholder="• Graduated with honors" required></textarea></div>'
    + '</div>';

  document.getElementById('education-list').insertAdjacentHTML('beforeend', html);
}

function addExperience() {
  expCount++;

  var html = '<div class="entry-card" id="exp-' + expCount + '">'
    + '<div class="entry-header">'
    + '<span class="entry-label">Entry ' + expCount + '</span>'
    + '<button type="button" class="remove-btn" onclick="document.getElementById(\'exp-' + expCount + '\').remove()">Remove</button>'
    + '</div>'
    + '<div class="form-group"><label>Company Name</label>'
    + '<input type="text" name="company[]" placeholder="Tech Solutions Inc." required></div>'
    + '<div class="form-group"><label>Job Position / Title</label>'
    + '<input type="text" name="job_title[]" placeholder="Software Engineer" required></div>'
    + '<div class="form-row">'
    + '<div class="form-group"><label>Date Started</label>'
    + '<input type="text" name="exp_start[]" placeholder="January 2023" required></div>'
    + '<div class="form-group"><label>Date Ended</label>'
    + '<input type="text" name="exp_end[]" placeholder="Present" required></div>'
    + '</div>'
    + '<div class="form-group"><label>Job Details / Achievements</label>'
    + '<textarea name="exp_details[]" rows="4" placeholder="• Developed responsive web applications" required></textarea></div>'
    + '</div>';

  document.getElementById('experience-list').insertAdjacentHTML('beforeend', html);
}

addEducation();
addExperience();