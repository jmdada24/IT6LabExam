<?php /* simple SPA-style dashboard */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>TechSkills Institute — Students & Courses</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="/frontend/css/style.css" />
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>TechSkills Institute — Admin</h1>
      <div class="tabs">
        <button class="tab active" data-tab="students">Students</button>
        <button class="tab" data-tab="courses">Courses</button>
      </div>
    </div>

    <!-- Students Pane -->
    <section id="pane-students" class="card">
      <h2>Students</h2>
      <div class="grid grid-3">
        <div>
          <label for="student-fn">First name</label>
          <input id="student-fn" placeholder="e.g., Ana" />
        </div>
        <div>
          <label for="student-ln">Last name</label>
          <input id="student-ln" placeholder="e.g., Santos" />
        </div>
        <div>
          <label for="student-email">Email</label>
          <input id="student-email" placeholder="e.g., ana@example.com" />
        </div>
        <div>
          <label for="student-course">Course</label>
          <select id="student-course"></select>
        </div>
        <div class="grid">
          <input type="hidden" id="student-id" />
          <button class="primary" id="btn-student-save">Save Student</button>
          <div id="student-status" class="notice hidden"></div>
        </div>
      </div>
    </section>

    <section class="card">
      <table id="students-table" class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Course</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </section>

    <!-- Courses Pane -->
    <section id="pane-courses" class="card hidden">
      <h2>Courses</h2>
      <div class="grid grid-3">
        <div>
          <label for="course-code">Course Code</label>
          <input id="course-code" placeholder="e.g., DB101" />
        </div>
        <div>
          <label for="course-name">Course Name</label>
          <input id="course-name" placeholder="e.g., Relational Databases" />
        </div>
        <div>
          <label for="course-desc">Description</label>
          <input id="course-desc" placeholder="Optional" />
        </div>
        <div class="grid">
          <input type="hidden" id="course-id" />
          <button class="primary" id="btn-course-save">Save Course</button>
          <div id="course-status" class="notice hidden"></div>
        </div>
      </div>
    </section>

    <section id="courses-list" class="card hidden">
      <table id="courses-table" class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Code</th>
            <th>Name</th>
            <th>Description</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </section>

    <p class="notice">
      Tip: Empty required fields or invalid email will show friendly errors from the API.
    </p>
  </div>

  <script src="/frontend/javascript/api.js"></script>
  <script src="/frontend/javascript/courses.js"></script>
  <script src="/frontend/javascript/students.js"></script>
  
  <script>
    // Tabs
    const tabs = document.querySelectorAll('.tab');
    const paneStudents = document.getElementById('pane-students');
    const studentsTable = document.getElementById('students-table').parentElement;
    const paneCourses = document.getElementById('pane-courses');
    const coursesList = document.getElementById('courses-list');

    tabs.forEach(t => t.addEventListener('click', () => {
      tabs.forEach(x => x.classList.remove('active'));
      t.classList.add('active');
      const tab = t.dataset.tab;
      const showStudents = tab === 'students';
      paneStudents.classList.toggle('hidden', !showStudents);
      studentsTable.classList.toggle('hidden', !showStudents);
      paneCourses.classList.toggle('hidden', showStudents);
      coursesList.classList.toggle('hidden', showStudents);
    }));

    // Student save button
    document.getElementById('btn-student-save').addEventListener('click', async (e) => {
      e.preventDefault();
      const email = document.getElementById('student-email').value.trim();
      if (!email || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email)) {
        showToast('Validation Error', 'Please enter a valid email.', 'error');
        return;
      }
      await submitStudent(e);
    });

    // Course save button
    document.getElementById('btn-course-save').addEventListener('click', async (e) => {
      e.preventDefault();
      await submitCourse(e);
    });

    // Table click handlers
    document.querySelector('#students-table tbody').addEventListener('click', studentsTableClick);
    document.querySelector('#courses-table tbody').addEventListener('click', coursesTableClick);

    // Initial loads
    (async () => {
      await loadCourseOptions();
      await loadStudents();
      await loadCourses();
    })();
  </script>
</body>
</html>